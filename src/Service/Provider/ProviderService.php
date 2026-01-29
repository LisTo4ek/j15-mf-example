<?php

declare(strict_types=1);

namespace App\Service\Provider;

use App\Service\Http\HttpClientFactoryInterface;
use App\Service\Http\HttpClientInterface;
use App\Service\Http\HttpClientOptions;
use App\Service\Log\HttpLogger;
use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\Builder\ResponseBuilder;
use App\Service\Provider\Exception\ProviderBadResponseException;
use App\Service\Provider\Exception\ProviderErrorResponseException;
use App\Service\Provider\Exception\ProviderException;
use App\Service\Provider\Exception\ProviderHttpException;
use App\Service\Provider\Exception\ProviderSerializationException;
use App\Service\Provider\Request\ProviderRequestInterface;
use App\Service\Provider\Response\ProviderResponseInterface;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\PromiseInterface;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Client\RequestExceptionInterface;
use Psr\Http\Message\ResponseInterface;

abstract class ProviderService
{
    private readonly HttpClientInterface $client;

    public function __construct(
        private readonly HttpRequestBuilder $httpRequestBuilder,
        private readonly ResponseBuilder $responseBuilder,
        HttpClientFactoryInterface $clientFactory,
        ?HttpLogger $logger,
        ?HttpClientOptions $options,
    ) {
        $options = $options ?? new HttpClientOptions();

        $this->client = $clientFactory->create($options, $logger);
    }

    /**
     * @throws ProviderException
     */
    protected function send(ProviderRequestInterface $request): ProviderResponseInterface
    {
        return $this->sendAsync($request)->wait();
    }

    /**
     * @throws ProviderException
     */
    protected function sendAsync(ProviderRequestInterface $request): PromiseInterface
    {
        return $this->doSend($request)
            ->then(
                function (ResponseInterface $httpResponse) use ($request) {
                    return $this->buildResponse($httpResponse, $request->getResponseClassName());
                },
                static function (\Throwable $e) {
                    $err = $e::class;

                    if ($e instanceof ClientExceptionInterface) {
                        $httpRequest = $e instanceof RequestExceptionInterface ||
                        $e instanceof NetworkExceptionInterface
                            ? $e->getRequest()
                            : null;

                        $httpResponse = $e instanceof RequestException
                            ? $e->getResponse()
                            : null;

                        $code = $httpResponse?->getStatusCode() ?? $e->getCode();

                        throw new ProviderHttpException(
                            'Provider client error: ' . $err . ' [' . $code . ']',
                            $code,
                            null,
                            $httpRequest,
                            $httpResponse,
                        );
                    }

                    throw new ProviderException(
                        'Provider error: ' . $err,
                        $e->getCode(),
                        null,
                    );
                }
            );
    }

    abstract protected function getBaseUrl(ProviderRequestInterface $request): string;

    abstract protected function getResponseFormat(string $className): string;

    protected function getErrorResponseClass(): ?string
    {
        return null;
    }

    protected function isSuccess(ResponseInterface $httpResponse): bool
    {
        return $httpResponse->getStatusCode() >= 200 && $httpResponse->getStatusCode() <= 299;
    }

    /**
     * @throws ProviderException
     */
    private function doSend(ProviderRequestInterface $request): PromiseInterface
    {
        $httpRequest = $this->httpRequestBuilder->build(
            $request,
            $this->getBaseUrl($request),
        );

        try {
            return $this->client->sendAsync($httpRequest);
        } catch (\Throwable $e) {
            throw new ProviderException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @throws ProviderSerializationException
     * @throws ProviderBadResponseException
     * @throws ProviderErrorResponseException
     */
    private function buildResponse(
        ResponseInterface $httpResponse,
        string $className,
    ): ProviderResponseInterface {
        if (!$this->isSuccess($httpResponse)) {
            if ($this->getErrorResponseClass() !== null) {
                return $this->responseBuilder->build(
                    (string) $httpResponse->getBody(),
                    $this->getErrorResponseClass(),
                    $this->getResponseFormat($className),
                );
            }

            throw new ProviderErrorResponseException($httpResponse);
        }

        return $this->responseBuilder->build(
            (string) $httpResponse->getBody(),
            $className,
            $this->getResponseFormat($className),
        );
    }
}
