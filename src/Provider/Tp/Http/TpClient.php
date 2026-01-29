<?php

declare(strict_types=1);

namespace App\Provider\Tp\Http;

use App\Provider\Common\Builder\HttpRequestBuilder;
use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Exception\ProviderBadResponseException;
use App\Provider\Common\Exception\ProviderException;
use App\Provider\Common\Exception\ProviderHttpException;
use App\Provider\Common\Exception\ProviderSerializationException;
use App\Provider\Tp\Http\Log\TpApiLogger;
use App\Provider\Tp\Request\TpRequest;
use App\Provider\Tp\Response\TpErrorResponse;
use App\Provider\Tp\Response\TpResponse;
use App\Provider\Tp\TpConfig;
use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Http\HttpClientInterface;
use App\Service\Http\HttpClientOptions;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

// TODO: add unit test
class TpClient
{
    private const HOST_TEST = 'eu-test.oppwa.com';
    private const HOST_PROD = 'eu-prod.oppwa.com';
    private const API_VERSION = 'v1';

    private readonly HttpClientInterface $client;

    public function __construct(
        private readonly TpConfig $config,
        private readonly HttpRequestBuilder $requestBuilder,
        private readonly ResponseBuilder $responseBuilder,
        TpApiLogger $logger,
        HttpClientFactoryInterface $clientFactory,
    ) {
        $options = new HttpClientOptions(
            proxy: $config->providerProxy,
        );

        $this->client = $clientFactory->create($options, $logger);
    }

    /**
     * @throws ProviderException
     */
    public function send(TpRequest $request): TpResponse
    {
        $request->entityId = $this->config->entityId;

        $httpRequest = $this->requestBuilder->build(
            $request,
            $this->getBaseUri(),
            [
                'Authorization' => 'Bearer ' . $this->config->token,
            ],
            HttpRequestBuilder::FORMAT_FORM_URLENCODED
        );

        try {
            $httpResponse = $this->client->send($httpRequest);
        } catch (ClientExceptionInterface $e) {
            $httpResponse = $this->processClientException($httpRequest, $e);
        } catch (\Throwable $e) {
            throw new ProviderException($e->getMessage(), $e->getCode(), $e);
        }

        return $this->buildTpResponse($httpResponse, $request->getResponseClassName());
    }

    /**
     * @throws ProviderHttpException
     */
    private function processClientException(
        RequestInterface $httpRequest,
        ClientExceptionInterface $e,
    ): ResponseInterface {
        if ($e instanceof RequestException) {
            $httpRequest = $e->getRequest();
            $httpResponse = $e->getResponse();
        } else {
            $httpResponse = null;
        }

        if (!$httpResponse) {
            throw new ProviderHttpException($e->getMessage(), $e->getCode(), $e, $httpRequest, $httpResponse);
        }

        return $httpResponse;
    }

    private function isSuccess(ResponseInterface $httpResponse): bool
    {
        return $httpResponse->getStatusCode() >= 200 && $httpResponse->getStatusCode() < 300;
    }

    /**
     * @throws ProviderBadResponseException
     * @throws ProviderSerializationException
     */
    private function buildTpResponse(ResponseInterface $httpResponse, string $className): TpResponse
    {
        if ($this->isSuccess($httpResponse)) {
            /** @var TpResponse $response */
            $response = $this->responseBuilder->build(
                (string) $httpResponse->getBody(),
                $className,
                ResponseBuilder::FORMAT_JSON,
            );
        } else {
            /** @var TpErrorResponse $response */
            $response = $this->responseBuilder->build(
                (string) $httpResponse->getBody(),
                TpErrorResponse::class,
                ResponseBuilder::FORMAT_JSON,
            );
            $response->httpStatusCode = $httpResponse->getStatusCode();
        }

        return $response;
    }

    private function getBaseUri(): string
    {
        $host = $this->config->testMode
            ? self::HOST_TEST
            : self::HOST_PROD;

        return \sprintf('https://%s/%s', $host, self::API_VERSION);
    }
}
