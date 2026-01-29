<?php

declare(strict_types=1);

namespace App\Service\MailService;

use App\Service\AuthService\AuthService;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\MailService\Dto\SendReportDto;
use App\Service\MailService\Log\MailServiceApiLog;
use App\Service\MailService\Request\MailServiceSendReportRequest;
use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\ProviderService;
use App\Service\Provider\Request\ProviderRequestInterface;

class MailService extends ProviderService
{
    public function __construct(
        private readonly MailServiceConfig $config,
        private readonly AuthService $authService,
        HttpRequestBuilder $httpRequestBuilder,
        ResponseBuilder $responseBuilder,
        MailServiceApiLog $logger,
        HttpClientFactoryInterface $clientFactory,
    ) {
        parent::__construct($httpRequestBuilder, $responseBuilder, $clientFactory, $logger, null);
    }

    /**
     * @throws \Exception
     */
    public function sendReport(SendReportDto $dto): void
    {
        $token = $this->getAccessToken();
        $request = $this->createReportRequest($dto, $token);

        $this->send($request);
    }

    protected function getBaseUrl(ProviderRequestInterface $request): string
    {
        return $this->config->host;
    }

    protected function getResponseFormat(string $className): string
    {
        return ResponseBuilder::FORMAT_JSON;
    }

    /**
     * @throws \Exception
     */
    private function getAccessToken(): string
    {
        if (!$this->config->host) {
            throw new \RuntimeException('Mail service host is not configured.');
        }

        $token = $this->authService->getSessionToken();
        if (!$token) {
            throw new \RuntimeException('Failed to get session token.');
        }

        return $token;
    }

    private function createReportRequest(SendReportDto $dto, string $token): MailServiceSendReportRequest
    {
        return new MailServiceSendReportRequest(
            $dto->reportType,
            $dto->reportLink,
            $dto->userName,
            $dto->userEmail,
            $token,
        );
    }
}
