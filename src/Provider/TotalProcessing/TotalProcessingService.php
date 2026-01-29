<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing;

use App\Domain\Dto\NextStepDto;
use App\Entity\Enum\Provider;
use App\Provider\TestScenario\ProviderScenarioService;
use App\Provider\TotalProcessing\Command\PaymentRefundCommand;
use App\Provider\TotalProcessing\Command\TpPaymentCaptureCommand;
use App\Provider\TotalProcessing\Command\TpPaymentCommand;
use App\Provider\TotalProcessing\Command\TpPaymentVoidCommand;
use App\Provider\TotalProcessing\Dto\TpResultDto;
use App\Provider\TotalProcessing\Entity\TpPaymentCode;
use App\Provider\TotalProcessing\Entity\TpPaymentType;
use App\Provider\TotalProcessing\Request\Resource\CustomerBrowser;
use App\Provider\TotalProcessing\Request\Resource\PaymentCard;
use App\Provider\TotalProcessing\Request\TotalProcessingAuthorizeRequest;
use App\Provider\TotalProcessing\Request\TotalProcessingCaptureRequest;
use App\Provider\TotalProcessing\Request\TotalProcessingRefundRequest;
use App\Provider\TotalProcessing\Request\TotalProcessingThreeDSecureRequest;
use App\Provider\TotalProcessing\Request\TotalProcessingVoidRequest;
use App\Provider\TotalProcessing\Response\Resource\ResultCode;
use App\Provider\TotalProcessing\Response\TotalProcessingErrorResponse;
use App\Provider\TotalProcessing\Response\TotalProcessingPaymentResponse;
use App\Provider\TotalProcessing\Response\TotalProcessingRefundResponse;
use App\Provider\TotalProcessing\Response\TotalProcessingResponse;
use App\Provider\TotalProcessing\Response\TotalProcessingThreeDSecureResponse;
use App\Provider\TotalProcessing\Service\TotalProcessing3DSStatusMatcher;
use App\Service\Link\NotificationUrlLinkGeneratorService;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Uid\Uuid;

/**
 * @property TotalProcessingOmnipayService $gateway
 */
class TotalProcessingService
{
    protected const string BLOCK_AUTHORIZE_RQ = 'block_authorize_rq';
    protected const string BLOCK_AUTHORIZE_RS = 'block_authorize_rs';
    protected const string BLOCK_PURCHASE_RQ = 'block_purchase_rq';
    protected const string BLOCK_PURCHASE_RS = 'block_purchase_rs';
    protected const string BLOCK_CAPTURE_RQ = 'block_capture_rq';
    protected const string BLOCK_CAPTURE_RS = 'block_capture_rs';
    protected const string BLOCK_VOID_RQ = 'block_void_rq';
    protected const string BLOCK_VOID_RS = 'block_void_rs';
    protected const string BLOCK_REFUND_RQ = 'block_refund_rq';
    protected const string BLOCK_REFUND_RS = 'block_refund_rs';

    protected const PROVIDER = Provider::TOTAL_PROCESSING;

    public function __construct(
        protected readonly NotificationUrlLinkGeneratorService $linkGeneratorService,
        protected readonly TotalProcessingOmnipayService $gateway,
        protected readonly ExceptionLogger $logger,
        protected readonly ProviderScenarioService $scenarioService,
    ) {
    }

    public function authorize(TpPaymentCommand $command): TpResultDto
    {
        $request = TotalProcessingAuthorizeRequest::create(
            $command->orderId,
            $command->amount,
            $command->currency,
            PaymentCard::create(
                $command->card->firstName,
                $command->card->lastName,
                $command->card->number,
                $command->card->expMonth,
                $command->card->expYear,
                $command->card->cvv,
            ),
            $command->customer?->ip,
            null,
            $this->linkGeneratorService->generate(static::PROVIDER),
            $command->challengeIndicator,
            $command->customer ? CustomerBrowser::create($command->customer->userAgent) : null,
        );

        try {
            $this->scenarioService->block(static::BLOCK_AUTHORIZE_RQ);
            /** @var TotalProcessingResponse $response */
            $response = $this->gateway->authorize($request);
            $this->scenarioService->block(static::BLOCK_AUTHORIZE_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse(null);
        }

        return $this->processResponse($response);
    }

    public function purchase(TpPaymentCommand $command): TpResultDto
    {
        $request = TotalProcessingAuthorizeRequest::create(
            $command->orderId,
            $command->amount,
            $command->currency,
            PaymentCard::create(
                $command->card->firstName,
                $command->card->lastName,
                $command->card->number,
                $command->card->expMonth,
                $command->card->expYear,
                $command->card->cvv,
            ),
            null,
            null,
            null,
            $command->challengeIndicator,
        );

        try {
            $this->scenarioService->block(static::BLOCK_PURCHASE_RQ);
            /** @var TotalProcessingResponse $response */
            $response = $this->gateway->purchase($request);
            $this->scenarioService->block(static::BLOCK_PURCHASE_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse(null);
        }

        return $this->processResponse($response);
    }

    public function capture(TpPaymentCaptureCommand $command): TpResultDto
    {
        $request = TotalProcessingCaptureRequest::create(
            $command->paymentId,
            $command->amount,
            $command->currency,
        );

        try {
            $this->scenarioService->block(static::BLOCK_CAPTURE_RQ);
            /** @var TotalProcessingResponse $response */
            $response = $this->gateway->capture($request);
            $this->scenarioService->block(static::BLOCK_CAPTURE_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse(null);
        }

        return $this->processResponse($response);
    }

    public function void(TpPaymentVoidCommand $command): TpResultDto
    {
        $request = TotalProcessingVoidRequest::create($command->paymentId);

        try {
            $this->scenarioService->block(static::BLOCK_VOID_RQ);
            /** @var TotalProcessingResponse $response */
            $response = $this->gateway->void($request);
            $this->scenarioService->block(static::BLOCK_VOID_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse(null);
        }

        return $this->processResponse($response);
    }

    public function refundPayment(PaymentRefundCommand $command): TpResultDto
    {
        $request = TotalProcessingRefundRequest::create($command->paymentId, $command->amount, $command->currency);

        try {
            $this->scenarioService->block(static::BLOCK_REFUND_RQ);
            /** @var TotalProcessingRefundResponse|TotalProcessingErrorResponse|null $response */
            $response = $this->gateway->refund($request);
            $this->scenarioService->block(static::BLOCK_REFUND_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse(null);
        }

        return $this->processResponse($response);
    }

    public function checkThreeDSecureSupport(TpPaymentCommand $command): TpResultDto
    {
        try {
            $request = TotalProcessingThreeDSecureRequest::create(
                Uuid::v4()->toRfc4122(),
                $command->amount,
                $command->currency,
                PaymentCard::create(
                    $command->card->firstName,
                    $command->card->lastName,
                    $command->card->number,
                    $command->card->expMonth,
                    $command->card->expYear,
                    $command->card->cvv,
                ),
                $command->customer?->ip,
                null,
                $this->linkGeneratorService->generate(static::PROVIDER),
                $command->customer ? CustomerBrowser::create($command->customer->userAgent) : null,
            );

            /** @var TotalProcessingThreeDSecureResponse $threeDSecureResponse */
            $threeDSecureResponse = $this->gateway->threeDSecure($request);
            if (!TotalProcessing3DSStatusMatcher::isSupported($threeDSecureResponse->getThreeDSecure()->getEci())) {
                return TpResultDto::create(
                    code: TpPaymentCode::REJECTED,
                    declineReason: '3DS secure is not supported',
                );
            }
        } catch (\Throwable) {
            return TpResultDto::create(
                code: TpPaymentCode::REJECTED,
                declineReason: 'Processing error.',
            );
        }

        return TpResultDto::create(
            code: TpPaymentCode::SUCCESS,
        );
    }

    protected function processResponse(?TotalProcessingResponse $response): TpResultDto
    {
        if ($response instanceof TotalProcessingErrorResponse) {
            return TpResultDto::create(
                code: TpPaymentCode::REJECTED,
                providerRefId: $response->getId(),
                declineReason: $response->getResult()?->getDescription(),
                timestamp: $response->getTimestamp(),
            );
        }

        if (!$response instanceof TotalProcessingPaymentResponse) {
            return TpResultDto::create(
                code: TpPaymentCode::PENDING,
                providerRefId: $response ? (\method_exists($response, 'getId') ? $response->getId() : null) : null,
                timestamp: $response?->getTimestamp(),
            );
        }

        $nextStep = $response->isRedirected
            ? NextStepDto::create('POST', $response->redirectContent, true)
            : null;

        $paymentType = TpPaymentType::tryFrom($response->getPaymentType());
        $paymentCode = $this->getPaymentCode($response->getResult()->getCode());

        return TpResultDto::create(
            code: $paymentCode,
            type: $paymentType,
            providerRefId: $response->getId(),
            merchantId: $response->getMerchantTransactionId(),
            declineReason: $paymentCode->isRejected() ? $response->getResult()->getDescription() : '',
            amount: $response->getAmount(),
            eci: $response->getThreeDSecure()?->getEci(),
            nextStep: $nextStep,
            timestamp: $response->getTimestamp(),
        );
    }

    private function getPaymentCode(string $code): TpPaymentCode
    {
        if (\preg_match(ResultCode::SUCCESSFULLY_PROCESSED_TRANSACTIONS_MASK, $code) === 1) {
            return TpPaymentCode::SUCCESS;
        }

        if (\preg_match(ResultCode::TRANSACTIONS_SHOULD_BE_MANUALLY_REVIEWED, $code) === 1) {
            return TpPaymentCode::MANUAL_REVIEW;
        }

        if (\preg_match(ResultCode::PENDING_TRANSACTIONS, $code) === 1) {
            return TpPaymentCode::PENDING;
        }

        return TpPaymentCode::REJECTED;
    }
}
