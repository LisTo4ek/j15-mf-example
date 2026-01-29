<?php

declare(strict_types=1);

namespace App\Provider\Amex;

use App\Domain\Dto\NextStepDto;
use App\Entity\Enum\Provider;
use App\Provider\Amex\Command\AmexAuthenticationCommand;
use App\Provider\Amex\Command\AmexAuthorizationCommand;
use App\Provider\Amex\Command\AmexCaptureCommand;
use App\Provider\Amex\Command\AmexVoidCommand;
use App\Provider\Amex\Command\PaymentRefundCommand;
use App\Provider\Amex\Dto\AmexAddressDto;
use App\Provider\Amex\Dto\AmexCardDto;
use App\Provider\Amex\Dto\AmexResultDto;
use App\Provider\Amex\Dto\AmexTransactionDto;
use App\Provider\Amex\Enum\AmexAuthenticationStatus;
use App\Provider\Amex\Enum\AmexOrderStatus;
use App\Provider\Amex\Enum\AmexResultType;
use App\Provider\Amex\Enum\AmexTransactionType;
use App\Provider\Amex\Gateway\AmexGateway;
use App\Provider\Amex\Request\AuthenticatePayerRequest;
use App\Provider\Amex\Request\CaptureRequest;
use App\Provider\Amex\Request\CompleteAuthorizeRequest;
use App\Provider\Amex\Request\FetchTransactionsRequest;
use App\Provider\Amex\Request\InitiateAuthenticationRequest;
use App\Provider\Amex\Request\RefundRequest;
use App\Provider\Amex\Request\Resource\CustomerBrowser;
use App\Provider\Amex\Request\Resource\PaymentCard;
use App\Provider\Amex\Request\VoidRequest;
use App\Provider\Amex\Response\AmexErrorResponse;
use App\Provider\Amex\Response\AmexPaymentResponse;
use App\Provider\Amex\Response\AmexResponse;
use App\Provider\Amex\Response\FetchTransactionsResponse;
use App\Provider\Amex\Response\Resource\AmexPayment;
use App\Provider\Amex\Response\Resource\AmexPaymentInterface;
use App\Provider\TestScenario\ProviderScenarioService;
use App\Service\Link\NotificationUrlLinkGeneratorService;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Uid\Uuid;

class AmexService
{
    protected const string BLOCK_INIT_AUTH_RQ = 'block_init_auth_rq';
    protected const string BLOCK_INIT_AUTH_RS = 'block_init_auth_rs';
    protected const string BLOCK_AUTHENTICATE_RQ = 'block_authenticate_rq';
    protected const string BLOCK_AUTHENTICATE_RS = 'block_authenticate_rs';
    protected const string BLOCK_AUTHORIZE_RQ = 'block_authorize_rq';
    protected const string BLOCK_AUTHORIZE_RS = 'block_authorize_rs';
    protected const string BLOCK_CAPTURE_RQ = 'block_capture_rq';
    protected const string BLOCK_CAPTURE_RS = 'block_capture_rs';
    protected const string BLOCK_VOID_RQ = 'block_void_rq';
    protected const string BLOCK_VOID_RS = 'block_void_rs';
    protected const string BLOCK_REFUND_RQ = 'block_refund_rq';
    protected const string BLOCK_REFUND_RS = 'block_refund_rs';

    protected const Provider PROVIDER = Provider::AMEX;

    public function __construct(
        private readonly NotificationUrlLinkGeneratorService $linkGeneratorService,
        protected readonly AmexGateway $gateway,
        protected readonly ExceptionLogger $logger,
        protected readonly ProviderScenarioService $scenarioService,
    ) {
    }

    public function initAuthentication(AmexAuthenticationCommand $command): AmexResultDto
    {
        $request = InitiateAuthenticationRequest::create(
            $command->orderId,
            $command->transactionId,
            $command->currency,
            $this->createCard($command->card, $command->address),
        );

        try {
            $this->scenarioService->block(self::BLOCK_INIT_AUTH_RQ);
            /** @var AmexPaymentResponse|AmexErrorResponse $response */
            $response = $this->gateway->initiateAuthentication($request);
            $this->scenarioService->block(self::BLOCK_INIT_AUTH_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse($request->transactionId, null, $e->getMessage(), 0.0, true);
        }

        return $this->processResponse($request->transactionId, $response, null, 0.0, true);
    }

    public function authenticatePayer(AmexAuthenticationCommand $command): AmexResultDto
    {
        $request = AuthenticatePayerRequest::create(
            $command->orderId,
            $command->transactionId,
            $command->currency,
            $command->amount,
            $this->createCard($command->card, $command->address),
            CustomerBrowser::create(
                $command->customer->userAgent,
                $command->customer->ip,
            ),
            $this->linkGeneratorService->generate(static::PROVIDER),
        );

        try {
            $this->scenarioService->block(self::BLOCK_AUTHENTICATE_RQ);
            /** @var AmexPaymentResponse|AmexErrorResponse $response */
            $response = $this->gateway->authenticatePayerGateway($request);
            $this->scenarioService->block(self::BLOCK_AUTHENTICATE_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse($request->transactionId, null, $e->getMessage(), 0.0, true);
        }

        return $this->processResponse($request->transactionId, $response, null, 0.0, true);
    }

    public function authorize(AmexAuthorizationCommand $command): AmexResultDto
    {
        $request = CompleteAuthorizeRequest::create(
            orderId: $command->orderId,
            transactionId: $command->transactionId,
            currency: $command->currency,
            amount: $command->amount,
            card: $this->createCard($command->card, $command->address),
            customerBrowser: CustomerBrowser::create(
                $command->customer->userAgent,
                $command->customer->ip,
            ),
            transactionReference: $command->transactionReference,
            bookingReference: $command->travel?->bookingReference,
            travelAgentCode: $command->travel?->agentCode,
            travelAgentName: $command->travel?->agentName,
            documentType: $command->documentType,
            passenger: $command->passengers,
        );

        try {
            $this->scenarioService->block(self::BLOCK_AUTHORIZE_RQ);
            /** @var AmexPaymentResponse|AmexErrorResponse $response */
            $response = $this->gateway->completeAuthorize($request);
            $this->scenarioService->block(self::BLOCK_AUTHORIZE_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse($request->transactionId, null, $e->getMessage(), $command->amount, true);
        }

        return $this->processResponse($request->transactionId, $response, null, $command->amount, true);
    }

    public function capture(AmexCaptureCommand $command): AmexResultDto
    {
        $request = CaptureRequest::create(
            orderId: $command->orderId,
            transactionId: $command->transactionId,
            transactionReference: $command->transactionReference,
            amount: $command->amount,
            currency: $command->currency,
            correlationId: $command->transactionId,
            bookingReference: $command->travel?->bookingReference,
            travelAgentCode: $command->travel?->agentCode,
            travelAgentName: $command->travel?->agentName,
            documentType: $command->documentType,
            passenger: $command->passengers,
        );

        try {
            $this->scenarioService->block(self::BLOCK_CAPTURE_RQ);
            /** @var AmexPaymentResponse|AmexErrorResponse $response */
            $response = $this->gateway->capture($request);
            $this->scenarioService->block(self::BLOCK_CAPTURE_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse($request->transactionId, null, $e->getMessage(), $command->amount);
        }

        return $this->processResponse($request->transactionId, $response, null, $command->amount);
    }

    public function void(AmexVoidCommand $command): AmexResultDto
    {
        $request = VoidRequest::create(
            $command->orderId,
            $command->transactionId,
            $command->transactionReference,
        );

        try {
            $this->scenarioService->block(self::BLOCK_VOID_RQ);
            /** @var AmexPaymentResponse|AmexErrorResponse $response */
            $response = $this->gateway->void($request);
            $this->scenarioService->block(self::BLOCK_VOID_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse($request->transactionId, null, $e->getMessage());
        }

        return $this->processResponse($request->transactionId, $response);
    }

    public function refund(PaymentRefundCommand $command): AmexResultDto
    {
        $request = RefundRequest::create(
            orderId: $command->orderId,
            transactionId: Uuid::v6()->toRfc4122(),
            transactionReference: $command->transactionReference,
            amount: $command->amount,
            currency: $command->currency,
            correlationId: $command->correlationId,
            bookingReference: $command->travel?->bookingReference,
            travelAgentCode: $command->travel?->agentCode,
            travelAgentName: $command->travel?->agentName,
            documentType: $command->documentType,
            passenger: $command->passengers,
        );

        try {
            $this->scenarioService->block(self::BLOCK_REFUND_RQ);
            /** @var AmexPaymentResponse|AmexErrorResponse $response */
            $response = $this->gateway->refund($request);
            $this->scenarioService->block(self::BLOCK_REFUND_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse($request->transactionId, null, $e->getMessage(), $command->amount);
        }

        return $this->processResponse($request->transactionId, $response, null, $command->amount);
    }

    public function retrieve(string $orderId): ?AmexResultDto
    {
        $request = FetchTransactionsRequest::create($orderId);

        try {
            /** @var AmexResponse|null $result */
            $result = $this->gateway->retrieveTransactions($request);

            return $this->processFetchResponse($result);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return null;
        }
    }

    protected function processResponse(
        string $transactionId,
        ?AmexResponse $response,
        ?string $declineReason = null,
        ?float $amount = null,
        bool $isAuth = false,
    ): AmexResultDto {
        if ($response instanceof AmexErrorResponse) {
            return AmexResultDto::create(
                orderStatus: $isAuth ? AmexOrderStatus::FAILED : AmexOrderStatus::PENDING,
                authenticationStatus: $isAuth ? AmexAuthenticationStatus::FAILED : AmexAuthenticationStatus::PENDING,
                providerRefId: $transactionId,
                declineReason: $response->getError()?->getExplanation(),
                amount: $amount,
            );
        }

        if (!$response instanceof AmexPaymentResponse) {
            return AmexResultDto::create(
                orderStatus: AmexOrderStatus::PENDING,
                authenticationStatus: AmexAuthenticationStatus::PENDING,
                providerRefId: $transactionId,
                declineReason: $declineReason,
                amount: $amount,
            );
        }

        $orderStatus = AmexOrderStatus::tryFrom($response->getOrder()->getStatus()) ?? AmexOrderStatus::PENDING;
        $authStatus = AmexAuthenticationStatus::tryFrom($response->getOrder()->getAuthenticationStatus())
            ?? AmexAuthenticationStatus::PENDING;
        $nextStep = $response->isRedirected
            ? NextStepDto::create('POST', $response->redirectContent, true)
            : null;

        $type = AmexTransactionType::tryFrom($response->getTransaction()->getType());
        $result = AmexResultType::tryFrom($response->getResult());

        if ($type?->isAuthentication() && $result?->isFailure()) {
            $declineReason = $response->getOrder()->getAuthenticationStatus();
        } else {
            $declineReason = '';
        }

        $transaction = $this->processAmexPayment($response);

        return AmexResultDto::create(
            orderStatus: $orderStatus,
            authenticationStatus: $authStatus,
            providerRefId: $response->getTransaction()->getId(),
            declineReason: $declineReason,
            amount: $response->getTransaction()->getAmount(),
            nextStep: $nextStep,
            transactions: [$transaction],
        );
    }

    protected function processFetchResponse(?AmexResponse $response): ?AmexResultDto
    {
        if ($response instanceof AmexErrorResponse) {
            $isNotFound = \str_starts_with(
                \strtolower($response->getError()?->getExplanation() ?? ''),
                'unable to find order'
            );

            if ($isNotFound) {
                return AmexResultDto::create(
                    orderStatus: AmexOrderStatus::FAILED,
                    authenticationStatus: AmexAuthenticationStatus::FAILED,
                    notFound: true,
                );
            }
        }

        if (!$response instanceof FetchTransactionsResponse) {
            return null;
        }

        $orderStatus = AmexOrderStatus::tryFrom($response->getStatus()) ?? AmexOrderStatus::PENDING;
        $nextStep = $response->isRedirected
            ? NextStepDto::create('POST', $response->redirectContent, true)
            : null;

        $authStatus = $this->processAuthStatus($response->getTransactions());
        $transactions = $this->processAmexPayments($response->getTransactions());

        return AmexResultDto::create(
            orderStatus: $orderStatus,
            authenticationStatus: $authStatus,
            amount: $response->getAmount(),
            nextStep: $nextStep,
            transactions: $transactions,
        );
    }

    /**
     * @param array<AmexPaymentInterface> $amexPayments
     *
     * @return array<AmexTransactionDto>
     *
     * @throws \RuntimeException
     */
    private function processAmexPayments(array $amexPayments): array
    {
        $transactions = [];
        foreach ($amexPayments as $amexPayment) {
            $transactions[] = $this->processAmexPayment($amexPayment);
        }

        return $transactions;
    }

    /**
     * @throws \RuntimeException
     */
    private function processAmexPayment(AmexPaymentInterface $amexPayment): AmexTransactionDto
    {
        $amexAuthStatus = $amexPayment->getTransaction()->getAuthenticationStatus();
        $type = AmexTransactionType::tryFrom($amexPayment->getTransaction()->getType());
        if (!$type) {
            throw new \RuntimeException('Unsupported transaction type: ' . $amexPayment->getTransaction()->getType());
        }

        $result = AmexResultType::tryFrom($amexPayment->getResult());

        if ($type->isAuthentication() && $result->isFailure() && $amexAuthStatus) {
            $declineReason = $amexAuthStatus;
        } else {
            $declineReason = '';
        }

        return new AmexTransactionDto(
            $amexPayment->getTransaction()->getId(),
            $type,
            $result,
            $amexPayment->getTransaction()->getAmount(),
            $amexPayment->getCreatedAt(),
            $declineReason,
        );
    }

    /**
     * @param array<AmexPayment> $amexTransactions
     */
    private function processAuthStatus(array $amexTransactions): AmexAuthenticationStatus
    {
        $authStatus = AmexAuthenticationStatus::PENDING;
        foreach ($amexTransactions as $amexTransaction) {
            $amexAuthStatus = $amexTransaction->getTransaction()->getAuthenticationStatus();
            if ($amexAuthStatus) {
                $authStatus = AmexAuthenticationStatus::tryFrom($amexAuthStatus) ?? $authStatus;
            }
        }

        return $authStatus;
    }

    private function createCard(AmexCardDto $card, AmexAddressDto $address): PaymentCard
    {
        return PaymentCard::create(
            $card->firstName,
            $card->lastName,
            $card->number,
            $card->expMonth,
            $card->expYear,
            $card->cvv,
            $address->zip,
            $address->line1,
            $address->line2,
            $address->city,
            $address->country,
            $address->state,
            null,
            $address->email
        );
    }
}
