<?php

declare(strict_types=1);

namespace App\Provider\Yapily;

use App\Entity\Enum\Provider;
use App\Provider\ProviderHttpClientOptionsFactory;
use App\Provider\Yapily\Command\YapilyCheckCommand;
use App\Provider\Yapily\Command\YapilyPayCommand;
use App\Provider\Yapily\Dto\YapilyResultDto;
use App\Provider\Yapily\Enum\YapilyStatus;
use App\Provider\Yapily\Log\YapilyApiLog;
use App\Provider\Yapily\Request\YapilyCheckStatusRequest;
use App\Provider\Yapily\Request\YapilyHostedPaymentRequest;
use App\Provider\Yapily\Response\YapilyCheckStatusResponse;
use App\Provider\Yapily\Response\YapilyHostedPaymentResponse;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Link\NotificationUrlLinkGeneratorService;
use App\Service\Log\ExceptionLogger;
use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\Exception\ProviderConfigurationException;
use App\Service\Provider\Exception\ProviderConstraintViolationException;
use App\Service\Provider\Exception\ProviderHttpException;
use App\Service\Provider\ProviderService;
use App\Service\Provider\Request\ProviderRequestInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class YapilyService extends ProviderService
{
    private ?YapilyConfig $config = null;

    public function __construct(
        private readonly NotificationUrlLinkGeneratorService $linkGeneratorService,
        private readonly ExceptionLogger $exceptionLogger,
        private readonly ValidatorInterface $validator,
        HttpRequestBuilder $httpRequestBuilder,
        ResponseBuilder $responseBuilder,
        YapilyApiLog $logger,
        HttpClientFactoryInterface $clientFactory,
        ProviderHttpClientOptionsFactory $optionsFactory,
    ) {
        parent::__construct($httpRequestBuilder, $responseBuilder, $clientFactory, $logger, $optionsFactory->create());
    }

    /**
     * @throws ProviderConstraintViolationException
     */
    public function setConfig(YapilyConfig $config): void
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
    public function createHostedRequest(YapilyPayCommand $command): YapilyResultDto
    {
        $request = YapilyHostedPaymentRequest::create(
            paymentIdempotencyId: $command->paymentIdempotencyId,
            paymentReference: $command->paymentReference,
            amount: $command->amount,
            currency: $command->currency->value,
            redirectUrl: $this->linkGeneratorService->generate(Provider::YAPILY),
            accountName: $this->getConfig()->accountName,
            accountSortCode: $this->getConfig()->accountSortCode,
            accountNumber: $this->getConfig()->accountNumber,
            applicationUserId: $this->getConfig()->applicationId,
            applicationSecret: $this->getConfig()->applicationSecret,
        );

        try {
            /** @var YapilyHostedPaymentResponse $response */
            $response = $this->send($request);
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);

            return YapilyResultDto::create(
                status: YapilyStatus::FAILED,
                declineReason: $e->getMessage(),
            );
        }

        $hostedUrl = $response->getData()->getHostedUrl();

        return YapilyResultDto::create(
            status: $hostedUrl ? null : YapilyStatus::DECLINED,
            paymentRequestId: $response->getData()->getPaymentRequestId(),
            amount: $response->getData()->getPaymentRequestDetails()->amountDetails->amountToPay,
            authorisationExpiresAt: $response->getData()->getAuthorisationExpiresAt(),
            hostedUrl: $hostedUrl,
            statusUpdateDate: $response->getData()->getFirstPayment()?->getLastStatusDetails()?->getStatusUpdateDate(),
        );
    }

    public function checkStatus(YapilyCheckCommand $command): ?YapilyResultDto
    {
        $request = YapilyCheckStatusRequest::create(
            paymentRequestId: $command->paymentRequestId,
            applicationUserId: $this->config->applicationId,
            applicationSecret: $this->config->applicationSecret,
        );

        try {
            /** @var YapilyCheckStatusResponse $response */
            $response = $this->send($request);
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);

            if ($e instanceof ProviderHttpException && $e->getCode() === 404) {
                return YapilyResultDto::create(
                    status: YapilyStatus::NOT_FOUND,
                );
            }

            return null;
        }

        $isoStatus = $response->getData()->getFirstPayment()?->getLastStatusDetails()?->getIsoStatus()?->getIsoStatus();

        return YapilyResultDto::create(
            status: $response->getData()->getStatus(),
            isoStatus: $isoStatus,
            paymentRequestId: $response->getData()->getPaymentRequestId(),
            amount: $response->getData()->getPaymentRequestDetails()->amountDetails->amountToPay,
            authorisationExpiresAt: $response->getData()->getAuthorisationExpiresAt(),
            statusUpdateDate: $response->getData()->getFirstPayment()?->getLastStatusDetails()?->getStatusUpdateDate(),
        );
    }

    /**
     * @throws ProviderConfigurationException
     */
    protected function getBaseUrl(ProviderRequestInterface $request): string
    {
        return $this->getConfig()->apiUrl;
    }

    protected function getResponseFormat(string $className): string
    {
        return ResponseBuilder::FORMAT_JSON;
    }

    /**
     * @throws ProviderConfigurationException
     */
    private function getConfig(): YapilyConfig
    {
        if ($this->config === null) {
            throw new ProviderConfigurationException('Configuration is not set.');
        }

        return $this->config;
    }
}
