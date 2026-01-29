<?php

declare(strict_types=1);

namespace App\Provider\Paynt;

use App\Provider\Common\Builder\HttpRequestBuilder;
use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Tp\Http\Log\TpApiLogger;
use App\Provider\Tp\Http\TpClient;
use App\Provider\Tp\Request\TpQueryRequest;
use App\Provider\Tp\Response\TpResponse;
use App\Provider\Tp\TpConfig;
use App\Provider\Tp\TpQueryInterface;
use App\Provider\Tp\TpService;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Log\ExceptionLogger;

class PayntTerminalQueryService implements TpQueryInterface
{
    private TpService $tpService;

    public function __construct(
        PayntTerminalConfig $config,
        HttpRequestBuilder $requestBuilder,
        ResponseBuilder $responseBuilder,
        TpApiLogger $logger,
        HttpClientFactoryInterface $clientFactory,
        ExceptionLogger $exceptionLogger,
    ) {
        $client = new TpClient(
            $this->createConfig($config),
            $requestBuilder,
            $responseBuilder,
            $logger,
            $clientFactory,
        );

        $this->tpService = new TpService($client, $exceptionLogger);
    }

    public function query(TpQueryRequest $request): ?TpResponse
    {
        return $this->tpService->query($request);
    }

    private function createConfig(PayntTerminalConfig $config): TpConfig
    {
        return new TpConfig(
            entityId: $config->entityId,
            token: $config->token,
            testMode: (bool) $config->testMode,
            providerProxy: $config->providerProxy,
        );
    }
}
