<?php

declare(strict_types=1);

namespace App\Service\Erp;

use App\Service\AuthService\AuthService;
use App\Service\Erp\Log\ErpApiLog;
use App\Service\Erp\Request\ErpReportTripRequest;
use App\Service\Erp\Response\ErpReportTripResponse;
use App\Service\Erp\Response\Resource\TripInfo;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Log\ExceptionLogger;
use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\Exception\ProviderException;
use App\Service\Provider\ProviderService;
use App\Service\Provider\Request\ProviderRequestInterface;

class ErpService extends ProviderService
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly ExceptionLogger $exceptionLogger,
        private readonly ErpConfig $config,
        HttpRequestBuilder $httpRequestBuilder,
        ResponseBuilder $responseBuilder,
        ErpApiLog $logger,
        HttpClientFactoryInterface $clientFactory,
    ) {
        parent::__construct($httpRequestBuilder, $responseBuilder, $clientFactory, $logger, null);
    }

    public function getTripReport(string $tripId): ?TripInfo
    {
        if (!$this->config->host) {
            return null;
        }

        $token = $this->authService->getSessionToken();
        if (!$token) {
            return null;
        }

        $request = ErpReportTripRequest::create($tripId, $token);

        try {
            /** @var ErpReportTripResponse $response */
            $response = $this->send($request);
        } catch (ProviderException $e) {
            $this->exceptionLogger->error($e);

            return null;
        }

        return $response->getData()[0] ?? null;
    }

    protected function getBaseUrl(ProviderRequestInterface $request): string
    {
        return $this->config->host;
    }

    protected function getResponseFormat(string $className): string
    {
        return ResponseBuilder::FORMAT_JSON;
    }
}
