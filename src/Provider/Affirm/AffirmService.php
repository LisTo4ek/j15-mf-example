<?php

declare(strict_types=1);

namespace App\Provider\Affirm;

use App\Domain\Helper\Money;
use App\Provider\Affirm\Builder\AffirmHttpRequestBuilder;
use App\Provider\Affirm\Builder\AffirmResponseBuilder;
use App\Provider\Affirm\Command\CaptureCommand;
use App\Provider\Affirm\Command\FetchCommand;
use App\Provider\Affirm\Command\PaymentCommand;
use App\Provider\Affirm\Command\RefundCommand;
use App\Provider\Affirm\Command\VoidCommand;
use App\Provider\Affirm\Dto\AffirmChargeDto;
use App\Provider\Affirm\Dto\AffirmErrorDto;
use App\Provider\Affirm\Dto\AffirmTransactionDto;
use App\Provider\Affirm\Enum\AffirmTransactionType;
use App\Provider\Affirm\Http\Log\AffirmProviderApiLog;
use App\Provider\Affirm\Request\AffirmAuthorizeRequest;
use App\Provider\Affirm\Request\AffirmCaptureRequest;
use App\Provider\Affirm\Request\AffirmFetchRequest;
use App\Provider\Affirm\Request\AffirmRefundRequest;
use App\Provider\Affirm\Request\AffirmRequest;
use App\Provider\Affirm\Request\AffirmVoidRequest;
use App\Provider\Affirm\Response\AffirmErrorResponse;
use App\Provider\Affirm\Response\AffirmReadResponse;
use App\Provider\Affirm\Response\AffirmResponse;
use App\Provider\Affirm\Response\AffirmTransactionResponse;
use App\Provider\ProviderHttpClientOptionsFactory;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Log\ExceptionLogger;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;
use App\Service\Provider\Exception\ProviderHttpException;
use App\Service\Provider\ProviderService;
use App\Service\Provider\Request\ProviderRequestInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AffirmService extends ProviderService
{
    private const string LIVE_ENDPOINT = 'https://api.affirm.com/api/';
    private const string TEST_ENDPOINT = 'https://sandbox.affirm.com/api/';

    private const string ERROR_RESPONSE_CLASS = AffirmErrorResponse::class;

    private ?AffirmConfig $config = null;

    public function __construct(
        private readonly ExceptionLogger $exceptionLogger,
        private readonly ValidatorInterface $validator,
        AffirmHttpRequestBuilder $httpRequestBuilder,
        AffirmResponseBuilder $responseBuilder,
        AffirmProviderApiLog $logger,
        HttpClientFactoryInterface $clientFactory,
        ProviderHttpClientOptionsFactory $optionsFactory,
    ) {
        parent::__construct($httpRequestBuilder, $responseBuilder, $clientFactory, $logger, $optionsFactory->create());
    }

    /**
     * @throws ProviderConstraintViolationException
     */
    public function setConfig(AffirmConfig $config): void
    {
        $constraints = $this->validator->validate($config);
        if ($constraints->count() > 0) {
            throw new ProviderConstraintViolationException($constraints);
        }

        $this->config = $config;
    }

    /**
     * @throws ProviderConfigurationException
     */
    public function authorize(PaymentCommand $command): AffirmChargeDto|AffirmErrorDto
    {
        $affirmRequest = AffirmAuthorizeRequest::create(
            publicApiKey: $this->getConfig()->publicApiKey,
            privateApiKey: $this->getConfig()->privateApiKey,
            transactionId: $command->checkoutId,
            orderId: $command->orderId,
            referenceId: $command->referenceId,
        );

        return $this->doSend($affirmRequest);
    }

    /**
     * @throws ProviderConfigurationException
     */
    public function capture(CaptureCommand $command): AffirmTransactionDto|AffirmErrorDto
    {
        $affirmRequest = AffirmCaptureRequest::create(
            publicApiKey: $this->getConfig()->publicApiKey,
            privateApiKey: $this->getConfig()->privateApiKey,
            orderId: $command->orderId,
            transactionId: $command->transactionId,
        );

        return $this->doSend($affirmRequest, AffirmTransactionType::CAPTURE);
    }

    /**
     * @throws ProviderConfigurationException
     */
    public function void(VoidCommand $command): AffirmTransactionDto|AffirmErrorDto
    {
        $affirmRequest = AffirmVoidRequest::create(
            publicApiKey: $this->getConfig()->publicApiKey,
            privateApiKey: $this->getConfig()->privateApiKey,
            transactionId: $command->transactionId,
        );

        return $this->doSend($affirmRequest, AffirmTransactionType::VOID);
    }

    /**
     * @throws ProviderConfigurationException
     */
    public function refund(RefundCommand $command): AffirmTransactionDto|AffirmErrorDto
    {
        $affirmRequest = AffirmRefundRequest::create(
            publicApiKey: $this->getConfig()->publicApiKey,
            privateApiKey: $this->getConfig()->privateApiKey,
            transactionId: $command->transactionId,
            amount: Money::toInt($command->amount),
        );

        return $this->doSend($affirmRequest, AffirmTransactionType::REFUND);
    }

    /**
     * @throws ProviderConfigurationException
     */
    public function fetch(FetchCommand $command): AffirmChargeDto|AffirmErrorDto
    {
        $affirmRequest = AffirmFetchRequest::create(
            publicApiKey: $this->getConfig()->publicApiKey,
            privateApiKey: $this->getConfig()->privateApiKey,
            transactionId: $command->transactionId,
        );

        return $this->doSend($affirmRequest);
    }

    protected function getErrorResponseClass(): string
    {
        return self::ERROR_RESPONSE_CLASS;
    }

    protected function getBaseUrl(ProviderRequestInterface $request): string
    {
        $baseUrl = $this->config->testMode ? self::TEST_ENDPOINT : self::LIVE_ENDPOINT;

        return $baseUrl . $this->config->apiVersion;
    }

    protected function getResponseFormat(string $className): string
    {
        return ResponseBuilder::FORMAT_JSON;
    }

    /**
     * @throws ProviderConfigurationException
     */
    private function getConfig(): AffirmConfig
    {
        if ($this->config === null) {
            throw new ProviderConfigurationException('Configuration is not set.');
        }

        return $this->config;
    }

    private function doSend(
        AffirmRequest $affirmRequest,
        ?AffirmTransactionType $type = null,
    ): AffirmChargeDto|AffirmTransactionDto|AffirmErrorDto {
        try {
            /** @var AffirmResponse $response */
            $response = $this->send($affirmRequest);

            if ($response instanceof AffirmErrorResponse) {
                return self::createResultFromErrorResponse($response);
            }

            if ($response instanceof AffirmTransactionResponse) {
                if ($type !== null && $type !== $response->getType()) {
                    throw new \RuntimeException('Unexpected response type: ' . $response->getType()->value);
                }

                return self::createResultFromTransactionResponse($response);
            }

            if ($response instanceof AffirmReadResponse) {
                return self::createResultFromReadResponse($response);
            }

            throw new \RuntimeException('Unexpected response class: ' . $response::class);
        } catch (\Throwable $e) {
            return $this->createResultFromThrowable($e);
        }
    }

    private static function createResultFromTransactionResponse(
        AffirmTransactionResponse $response
    ): AffirmTransactionDto {
        return new AffirmTransactionDto(
            type: $response->getType(),
            id: $response->getId(),
            amount: $response->getAmount(),
            createdAt: $response->getCreated() ?? new \DateTimeImmutable(),
        );
    }

    private static function createResultFromReadResponse(
        AffirmReadResponse $response
    ): AffirmChargeDto {
        return new AffirmChargeDto(
            id: $response->getId(),
            status: $response->getStatus(),
            amount: $response->getAmount(),
            refundedAmount: $response->getAmountRefunded(),
            createdAt: $response->getCreated() ?? new \DateTimeImmutable(),
        );
    }

    private static function createResultFromErrorResponse(AffirmErrorResponse $response): AffirmErrorDto
    {
        return new AffirmErrorDto(
            message: $response->getMessage(),
            failed: true,
            notFound: $response->getStatusCode() === 404,
        );
    }

    private function createResultFromThrowable(\Throwable $e): AffirmErrorDto
    {
        $isFailed = $e instanceof ProviderHttpException && $e->isClientError();
        $isNotFound = $e instanceof ProviderHttpException && $e->getCode() === 404;

        if ($isFailed) {
            $this->exceptionLogger->error($e);
        }

        return new AffirmErrorDto(
            message: $e->getMessage(),
            failed: $isFailed,
            notFound: $isNotFound,
        );
    }
}
