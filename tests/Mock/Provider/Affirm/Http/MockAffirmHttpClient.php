<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Affirm\Http;

use App\Service\Http\HttpClient;
use App\Tests\Mock\Provider\Affirm\Http\MockData\AffirmAuthorizeMockData;
use App\Tests\Mock\Provider\Affirm\Http\MockData\AffirmCaptureMockData;
use App\Tests\Mock\Provider\Affirm\Http\MockData\AffirmSearchMockData;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise as P;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;
use Mockery\Mock;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class MockAffirmHttpClient extends HttpClient
{
    private const string DIRECTORY = '/Http/MockData/ProviderBody/';
    private const string EXCEPTION_MESSAGE = 'Unknown merchant transaction id';

    public function sendAsync(RequestInterface $request, array $options = []): PromiseInterface
    {
        return P\Create::promiseFor($this->send($request, $options));
    }

    /**
     * @param array<string, mixed> $options
     */
    public function send(RequestInterface $request, array $options = []): ResponseInterface
    {
        $method = $request->getMethod();

        return match ($method) {
            'POST' => $this->configureForPost($request),
            'GET' => $this->configureForGet($request),
            default => new Response(404)
        };
    }

    private function configureForPost(RequestInterface $request): ResponseInterface
    {
        $uri = (string) $request->getUri();

        return match (true) {
            \str_contains($uri, 'capture') => $this->configureCaptureResponse($request),
            \str_contains($uri, 'void') => $this->configureVoidResponse(),
            \str_contains($uri, 'refund') => $this->configureRefundResponse(),
            \str_contains($uri, 'transactions') => $this->configureAuthorizeResponse($request),
            default => new Response(404)
        };
    }

    private function configureForGet(RequestInterface $request): ResponseInterface
    {
        $uri = (string) $request->getUri();

        return match (true) {
            \str_contains($uri, 'transactions') => $this->configureSearchResponse($uri),
            default => new Response(404)
        };
    }

    private function configureCaptureResponse(RequestInterface $request): ResponseInterface
    {
        $uri = (string) $request->getUri();

        foreach (AffirmCaptureMockData::getData() as $dataSet) {
            if (\str_contains($uri, $dataSet['transaction_id'])) {
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . self::DIRECTORY . $dataSet['bodyFile']
                );

                return new Response($dataSet['statusCode'], [], $responseBody);
            }
        }

        /** @var RequestInterface|Mock $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException(self::EXCEPTION_MESSAGE, $request);
    }

    private function configureVoidResponse(): ResponseInterface
    {
        return new Response();
    }

    private function configureRefundResponse(): ResponseInterface
    {
        return new Response();
    }

    private function configureAuthorizeResponse(RequestInterface $request): ResponseInterface
    {
        $body = \json_decode((string) $request->getBody(), true);

        foreach (AffirmAuthorizeMockData::getData() as $dataSet) {
            if (($body['transaction_id'] ?? null) === $dataSet['transaction_id']) {
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . self::DIRECTORY . $dataSet['bodyFile']
                );

                return new Response($dataSet['statusCode'], [], $responseBody);
            }
        }

        /** @var RequestInterface|Mock $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException(self::EXCEPTION_MESSAGE, $request);
    }

    private function configureSearchResponse(string $uri): Response
    {
        foreach (AffirmSearchMockData::getData() as $dataSet) {
            if (\str_contains($uri, $dataSet['transaction_id'])) {
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . self::DIRECTORY . $dataSet['bodyFile']
                );

                return new Response($dataSet['statusCode'], [], $responseBody);
            }
        }

        /** @var RequestInterface|Mock $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException(self::EXCEPTION_MESSAGE, $request);
    }
}
