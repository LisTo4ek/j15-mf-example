<?php

declare(strict_types=1);

namespace App\Provider\Stripe;

use App\Domain\Dto\NextStepDto;
use App\Domain\Helper\Money;
use App\Provider\Common\Exception\ProviderException;
use App\Provider\Common\Helper\CardholderNameExtractor;
use App\Provider\Common\Helper\ExpirationYearNormalizer;
use App\Provider\Common\Response\ProviderResponse;
use App\Provider\Stripe\Command\PaymentIntentCancelCommand;
use App\Provider\Stripe\Command\PaymentIntentCaptureCommand;
use App\Provider\Stripe\Command\PaymentIntentCreateCommand;
use App\Provider\Stripe\Command\PaymentIntentFetchCommand;
use App\Provider\Stripe\Command\PaymentIntentRefundCommand;
use App\Provider\Stripe\Command\PaymentIntentSearchCommand;
use App\Provider\Stripe\Command\PaymentMethodCreateCommand;
use App\Provider\Stripe\Dto\StripeCancelResultDto;
use App\Provider\Stripe\Dto\StripeCaptureResultDto;
use App\Provider\Stripe\Dto\StripeChargeDto;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeRefundDto;
use App\Provider\Stripe\Dto\StripeRefundResultDto;
use App\Provider\Stripe\Dto\StripeResultDto;
use App\Provider\Stripe\Dto\StripeTransactionStatus;
use App\Provider\Stripe\Gateway\StripePaymentIntentOmnipayService;
use App\Provider\Stripe\Request\Resource\StripeMandateData;
use App\Provider\Stripe\Request\Resource\StripePaymentCard;
use App\Provider\Stripe\Request\Resource\StripeQuery;
use App\Provider\Stripe\Request\StripeCancelRequest;
use App\Provider\Stripe\Request\StripeFetchTransactionRequest;
use App\Provider\Stripe\Request\StripePaymentCaptureRequest;
use App\Provider\Stripe\Request\StripePaymentMethodRequest;
use App\Provider\Stripe\Request\StripePaymentRequest;
use App\Provider\Stripe\Request\StripeRefundRequest;
use App\Provider\Stripe\Request\StripeSearchRequest;
use App\Provider\Stripe\Response\StripeErrorResponse;
use App\Provider\Stripe\Response\StripeFetchTransactionResponse;
use App\Provider\Stripe\Response\StripePaymentMethodResponse;
use App\Provider\Stripe\Response\StripePaymentResponse;
use App\Provider\Stripe\Response\StripeRefundResponse;
use App\Provider\Stripe\Response\StripeResponse;
use App\Provider\Stripe\Response\StripeSearchResponse;
use App\Provider\Stripe\Service\Stripe3DSStatusMatcher;
use App\Provider\TestScenario\ProviderScenarioService;
use GuzzleHttp\Exception\ClientException;

readonly class StripePaymentIntentService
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

    public function __construct(
        private StripePaymentIntentOmnipayService $service,
        private ProviderScenarioService $scenarioService,
    ) {
    }

    public function createPaymentMethod(PaymentMethodCreateCommand $command): StripeResultDto
    {
        try {
            /** @var StripePaymentMethodResponse $paymentMethod */
            $paymentMethod = $this->createCard($command);

            if (!$paymentMethod->getCard()->getThreeDSecureUsage()?->getSupported()) {
                return StripeResultDto::create(
                    status: StripePaymentIntentStatus::FAILED,
                    declineReason: '3D Secure is not supported',
                );
            }
        } catch (\Throwable) {
            return StripeResultDto::create(
                status: StripePaymentIntentStatus::FAILED,
                declineReason: 'Processing error',
            );
        }

        return StripeResultDto::create(
            status: StripePaymentIntentStatus::SUCCEEDED,
            id: $paymentMethod->getId(),
        );
    }

    public function createAndAuthorizePayment(PaymentIntentCreateCommand $command): StripeResultDto
    {
        try {
            $this->scenarioService->block(self::BLOCK_AUTHORIZE_RQ);
            /** @var StripePaymentResponse|StripeErrorResponse|null $result */
            $result = $this->authorize($command);
            $this->scenarioService->block(self::BLOCK_AUTHORIZE_RS);
        } catch (ProviderException $e) {
            return StripeResultDto::create(
                StripePaymentIntentStatus::FAILED,
                null,
                $command->transactionId,
                $e->getMessage(),
            );
        } catch (\Throwable) {
            return StripeResultDto::create(
                StripePaymentIntentStatus::PROCESSING,
                null,
                $command->transactionId,
            );
        }

        return $this->processResponse($result);
    }

    public function createAndPurchasePayment(PaymentIntentCreateCommand $command): StripeResultDto
    {
        try {
            $this->scenarioService->block(self::BLOCK_PURCHASE_RQ);
            /** @var StripePaymentResponse|StripeErrorResponse|null $result */
            $result = $this->purchase($command);
            $this->scenarioService->block(self::BLOCK_PURCHASE_RS);
        } catch (ProviderException $e) {
            return StripeResultDto::create(
                StripePaymentIntentStatus::FAILED,
                null,
                $command->transactionId,
                $e->getMessage(),
            );
        } catch (\Throwable) {
            return StripeResultDto::create(
                StripePaymentIntentStatus::PROCESSING,
                null,
                $command->transactionId,
            );
        }

        return $this->processResponse($result);
    }

    public function capturePaymentIntent(PaymentIntentCaptureCommand $command): StripeCaptureResultDto
    {
        try {
            $request = StripePaymentCaptureRequest::create(
                $command->transactionId,
                $command->paymentIntentId,
                $command->amount,
                $command->currency,
            );

            $this->scenarioService->block(self::BLOCK_CAPTURE_RQ);
            /** @var StripePaymentResponse|StripeErrorResponse|null $response */
            $response = $this->service->capture($request);
            $this->scenarioService->block(self::BLOCK_CAPTURE_RS);
        } catch (ProviderException $e) {
            return StripeCaptureResultDto::create(
                transactionId: $command->transactionId,
                status: StripeTransactionStatus::PENDING,
                declineReason: $e->getMessage(),
            );
        } catch (\Throwable) {
            return StripeCaptureResultDto::create(
                transactionId: $command->transactionId,
                status: StripeTransactionStatus::PENDING,
            );
        }

        if ($response instanceof StripeErrorResponse) {
            $error = $response->getError() ?? $response->getLastPaymentError();

            return StripeCaptureResultDto::create(
                transactionId: $command->transactionId,
                status: StripeTransactionStatus::FAILED,
                declineReason: \sprintf(
                    '%s Reason: %s',
                    $error?->getMessage() ?? '',
                    $error?->getDeclineCode() ?? 'unknown'
                ),
            );
        }

        $piStatus = StripePaymentIntentStatus::tryFrom($response->getStatus())
            ?? StripePaymentIntentStatus::PROCESSING;

        return StripeCaptureResultDto::create(
            transactionId: $command->transactionId,
            status: StripeTransactionStatus::SUCCEEDED,
            paymentIntentStatus: $piStatus,
            amount: $response->getAmountReceived(),
        );
    }

    public function cancelPaymentIntent(PaymentIntentCancelCommand $command): StripeCancelResultDto
    {
        try {
            $request = StripeCancelRequest::create(
                $command->paymentIntentId,
            );

            $this->scenarioService->block(self::BLOCK_VOID_RQ);
            /** @var StripePaymentResponse|StripeErrorResponse|null $response */
            $response = $this->service->cancel($request);
            $this->scenarioService->block(self::BLOCK_VOID_RS);
        } catch (ProviderException $e) {
            return new StripeCancelResultDto(
                paymentIntentId: $command->paymentIntentId,
                status: StripeTransactionStatus::FAILED,
                declineReason: $e->getMessage(),
            );
        } catch (\Throwable) {
            return new StripeCancelResultDto(
                paymentIntentId: $command->paymentIntentId,
                status: StripeTransactionStatus::PENDING,
            );
        }

        if ($response instanceof StripeErrorResponse) {
            $error = $response->getError() ?? $response->getLastPaymentError();

            return new StripeCancelResultDto(
                paymentIntentId: $command->paymentIntentId,
                status: StripeTransactionStatus::FAILED,
                declineReason: \sprintf(
                    '%s Reason: %s',
                    $error?->getMessage() ?? '',
                    $error?->getDeclineCode() ?? 'unknown'
                ),
            );
        }

        $piStatus = StripePaymentIntentStatus::tryFrom($response->getStatus())
            ?? StripePaymentIntentStatus::PROCESSING;

        $refundId = null;
        $created = null;
        $amount = 0;

        foreach (($response->getCharges()?->getData() ?? []) as $stripeCharge) {
            foreach ($stripeCharge->getRefunds()->getData() as $stripeRefund) {
                $refundId = $stripeRefund->getId();
                $created = $stripeRefund->getCreated();
                $amount = $stripeRefund->getAmount() ?? 0;
            }
        }

        return new StripeCancelResultDto(
            paymentIntentId: $command->paymentIntentId,
            status: StripeTransactionStatus::SUCCEEDED,
            paymentIntentStatus: $piStatus,
            created: $created,
            refundId: $refundId,
            amount: $amount,
        );
    }

    public function refundPaymentIntent(PaymentIntentRefundCommand $command): StripeRefundResultDto
    {
        try {
            $request = StripeRefundRequest::create($command->paymentIntentId, $command->amount);

            $this->scenarioService->block(self::BLOCK_REFUND_RQ);
            /** @var StripeRefundResponse|StripeErrorResponse|null $response */
            $response = $this->service->refund($request);
            $this->scenarioService->block(self::BLOCK_REFUND_RS);
        } catch (ProviderException $e) {
            return new StripeRefundResultDto(
                paymentIntentId: $command->paymentIntentId,
                status: StripeTransactionStatus::FAILED,
                declineReason: $e->getMessage(),
            );
        } catch (\Throwable) {
            return new StripeRefundResultDto(
                paymentIntentId: $command->paymentIntentId,
                status: StripeTransactionStatus::PENDING,
            );
        }

        if ($response instanceof StripeErrorResponse) {
            $error = $response->getError() ?? $response->getLastPaymentError();

            return new StripeRefundResultDto(
                paymentIntentId: $command->paymentIntentId,
                status: StripeTransactionStatus::FAILED,
                declineReason: \sprintf(
                    '%s Reason: %s',
                    $error?->getMessage() ?? '',
                    $error?->getDeclineCode() ?? 'unknown'
                ),
            );
        }

        return new StripeRefundResultDto(
            paymentIntentId: $command->paymentIntentId,
            status: StripeTransactionStatus::SUCCEEDED,
            created: $response->getCreated(),
            refundId: $response->getId(),
            amount: $response->getAmount() ?? 0,
        );
    }

    public function fetchPaymentIntent(PaymentIntentFetchCommand $command): ?StripeResultDto
    {
        try {
            /** @var StripeFetchTransactionResponse|StripeErrorResponse|null $paymentFetch */
            $paymentFetch = $this->service->fetchPaymentIntent(
                StripeFetchTransactionRequest::create($command->paymentIntentId)
            );
        } catch (\Throwable) {
            return null;
        }

        return $this->processResponse($paymentFetch);
    }

    public function searchPaymentIntent(PaymentIntentSearchCommand $command): ?StripeResultDto
    {
        try {
            /** @var StripeSearchResponse|StripeErrorResponse|null $paymentSearch */
            $paymentSearch = $this->service->search(
                StripeSearchRequest::create(
                    StripeQuery::create(
                        ['merchant_transaction_id' => $command->merchantId],
                        $command->status
                    )
                )
            );
        } catch (\Throwable) {
            return null;
        }

        return $this->processResponse($paymentSearch);
    }

    private function processResponse(
        ?StripeResponse $response,
    ): StripeResultDto {
        if ($response instanceof StripeErrorResponse) {
            $error = $response->getError() ?? $response->getLastPaymentError();

            return StripeResultDto::create(
                status: StripePaymentIntentStatus::FAILED,
                id: $response->getId() ?? $error?->getPaymentIntent()?->getId(),
                declineReason: \sprintf(
                    '%s Reason: %s',
                    $error?->getMessage() ?? '',
                    $error?->getDeclineCode() ?? 'unknown'
                ),
                created: $response->getCreated(),
            );
        }

        if (!$response instanceof StripePaymentResponse) {
            return StripeResultDto::create(
                StripePaymentIntentStatus::FAILED,
            );
        }

        $amount = $response->getAmount()
            ? Money::toFloat($response->getAmount())
            : null;

        $amountCaptured = $response->getAmountReceived()
            ? Money::toFloat($response->getAmountReceived())
            : null;

        $nextStep = $response->isRedirected
            ? NextStepDto::create('GET', $response->redirectContent, true)
            : null;

        $status = StripePaymentIntentStatus::tryFrom($response->getStatus()) ?? StripePaymentIntentStatus::PROCESSING;

        $charges = [];
        $refunds = [];
        $threeDSSecure = null;
        foreach (($response->getCharges()?->getData() ?? []) as $stripeCharge) {
            $threeDSSecure = $threeDSSecure ?? $stripeCharge->getPaymentMethodDetails()?->getCard()?->getThreeDSecure();

            $charges[] = new StripeChargeDto(
                id: $stripeCharge->getId(),
                amount: Money::toFloat($stripeCharge->getAmount() ?? 0),
                status: StripeTransactionStatus::tryFrom(
                    $stripeCharge->getStatus() ?? ''
                ) ?? StripeTransactionStatus::PENDING,
                paid: $stripeCharge->isPaid() ?? false,
                captured: $stripeCharge->isCaptured() ?? false,
                refunded: $stripeCharge->isRefunded() ?? false,
            );

            foreach ($stripeCharge->getRefunds()->getData() as $stripeRefund) {
                $refunds[] = new StripeRefundDto(
                    id: $stripeRefund->getId(),
                    amount: $stripeRefund->getAmount() ?? 0,
                    status: StripeTransactionStatus::tryFrom(
                        $stripeRefund->getStatus() ?? ''
                    ) ?? StripeTransactionStatus::PENDING,
                    created: $stripeRefund->getCreated(),
                );
            }
        }

        return StripeResultDto::create(
            status: $status,
            id: $response->getId(),
            merchantId: $response->getMetadata()?->getMerchantTransactionId(),
            captureTransactionId: $response->getMetadata()?->getCaptureTransactionId(),
            amount: $amount,
            amountCaptured: $amountCaptured,
            nextStep: $nextStep,
            threeDSecureStatus: Stripe3DSStatusMatcher::matchProviderStatus($threeDSSecure),
            charges: $charges,
            refunds: $refunds,
            created: $response->getCreated(),
        );
    }

    /**
     * @throws ProviderException
     * @throws ClientException
     */
    private function authorize(PaymentIntentCreateCommand $command): ?ProviderResponse
    {
        $request = $this->createRequest($command);

        return $this->service->authorize($request);
    }

    /**
     * @throws ProviderException
     */
    private function createCard(PaymentMethodCreateCommand $command): StripeResponse
    {
        $paymentCard = $this->createPaymentCard($command);
        $request = StripePaymentMethodRequest::create($paymentCard);

        /** @var StripePaymentMethodResponse|StripeErrorResponse|null $response */
        $response = $this->service->createCard($request);

        if (!$response instanceof StripePaymentMethodResponse) {
            throw new ProviderException('Failed to create payment method');
        }

        return $response;
    }

    /**
     * @throws ProviderException
     * @throws ClientException
     */
    private function purchase(PaymentIntentCreateCommand $command): ?ProviderResponse
    {
        $request = $this->createRequest($command);

        return $this->service->purchase($request);
    }

    private function createRequest(PaymentIntentCreateCommand $command): StripePaymentRequest
    {
        $paymentCard = !$command->paymentMethod ? $this->createPaymentCard($command->paymentMethodCreateCommand) : null;
        $mandateData = $this->createMandateData($command);

        return StripePaymentRequest::create(
            $command->transactionId,
            $command->amount,
            $command->currency,
            $command->paymentMethod,
            $command->source,
            $command->confirm,
            $command->returnUrl,
            $command->offSession,
            $command->request3DS,
            $paymentCard,
            $mandateData,
            $command->descriptorSuffix,
        );
    }

    private function createPaymentCard(?PaymentMethodCreateCommand $command): ?StripePaymentCard
    {
        if (!$command) {
            return null;
        }

        [$firstName, $lastName] = CardholderNameExtractor::extract($command->cardholderName);
        $expYear = ExpirationYearNormalizer::normalizer($command->expYear);

        return StripePaymentCard::create(
            $command->number,
            $command->expMonth,
            $expYear,
            $command->cvv,
            $firstName,
            $lastName,
            $command->email,
            $command->zip,
            $command->line1,
            $command->line2,
            $command->country,
            $command->city,
            $command->state,
        );
    }

    private function createMandateData(PaymentIntentCreateCommand $command): ?StripeMandateData
    {
        $mandateType = !empty($command->ip) && !empty($command->userAgent) ? 'online' : 'offline';

        return $mandateType === 'online'
            ? StripeMandateData::create(
                $mandateType,
                $command->ip,
                $command->userAgent
            )
            : null;
    }
}
