<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Paynt\Http;

use App\Provider\Paynt\Http\PayntHttpClient;
use App\Tests\Mock\Provider\Paynt\Http\MockData\PayntAuthorizeMockData;
use App\Tests\Mock\Provider\Paynt\Http\MockData\PayntThree3DSMockData;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Response;
use Mockery\Mock;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class MockPayntHttpClient extends PayntHttpClient
{
    /**
     * @param array<string, mixed>             $headers
     * @param string|array<string, mixed>|null $body
     */
    public function request(
        mixed $method,
        mixed $uri,
        array $headers = [],
        mixed $body = null,
        mixed $protocolVersion = '1.1'
    ): ResponseInterface {
        return match (true) {
            \str_contains($uri, 'https://eu-test.oppwa.com/v1/payments')
            => $this->configureAuthorizeResponse($body),
            \str_contains($uri, 'https://eu-test.oppwa.com/v1/threeDSecure')
            => $this->configureThreeDSecureResponse($body),
            default => new Response()
        };
    }

    public function configureAuthorizeResponse(string $requestBody): Response
    {
        foreach (PayntAuthorizeMockData::getData() as $dataSet) {
            if (\str_contains($requestBody, $dataSet['card'])) {
                $status = $dataSet['status'];
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($status, [], $responseBody);
            }
        }

        /** @var RequestInterface|Mock $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Unknown card', $request);
    }

    public function configureThreeDSecureResponse(string $requestBody): Response
    {
        foreach (PayntThree3DSMockData::getData() as $dataSet) {
            if (\str_contains($requestBody, $dataSet['card'])) {
                $status = $dataSet['status'];
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($status, [], $responseBody);
            }
        }

        /** @var RequestInterface|Mock $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Unknown card', $request);
    }
}
