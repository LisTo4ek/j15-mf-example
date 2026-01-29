<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\TotalProcessing\Http;

use App\Provider\TotalProcessing\Http\TotalProcessingHttpClient;
use App\Tests\Mock\Provider\TotalProcessing\Http\MockData\TotalProcessingAuthorizeMockData;
use App\Tests\Mock\Provider\TotalProcessing\Http\MockData\TotalProcessingThree3DSMockData;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Response;
use Mockery\MockInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class MockTotalProcessingHttpClient extends TotalProcessingHttpClient
{
    /**
     * @param array<string, string>       $headers
     * @param string|array<string, mixed> $body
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
        foreach (TotalProcessingAuthorizeMockData::getData() as $dataSet) {
            if (\str_contains($requestBody, $dataSet['card'])) {
                $status = $dataSet['status'];
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($status, [], $responseBody);
            }
        }

        /** @var RequestInterface|MockInterface $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Unknown card', $request);
    }

    public function configureThreeDSecureResponse(string $requestBody): Response
    {
        foreach (TotalProcessingThree3DSMockData::getData() as $dataSet) {
            if (\str_contains($requestBody, $dataSet['card'])) {
                $status = $dataSet['status'];
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($status, [], $responseBody);
            }
        }

        /** @var RequestInterface|MockInterface $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Unknown card', $request);
    }
}
