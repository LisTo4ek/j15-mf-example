<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Stripe\Http;

use App\Provider\Stripe\Http\StripeHttpClient;
use App\Tests\Mock\Provider\Stripe\Http\MockData\StripeAuthorizeMockData;
use App\Tests\Mock\Provider\Stripe\Http\MockData\StripePaymentMethodMockData;
use App\Tests\Mock\Provider\Stripe\Http\MockData\StripeRetrieveMockData;
use App\Tests\Mock\Provider\Stripe\Http\MockData\StripeSearchMockData;
use App\Tests\Mock\Provider\Stripe\Http\MockData\StripeSourceMockData;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class MockStripeHttpClient extends StripeHttpClient
{
    /**
     * @param array<string, mixed> $headers
     * @param string|array<string, mixed> $body
     */
    public function request(
        mixed $method,
        mixed $uri,
        array $headers = [],
        mixed $body = null,
        mixed $protocolVersion = '1.1',
    ): ResponseInterface {
        return match (true) {
            'POST' === $method
            && ('https://api.stripe.com/v1/payment_methods' === $uri) => $this->configurePaymentMethodResponse($body),
            'POST' === $method
            && ('https://api.stripe.com/v1/payment_intents' === $uri || 'https://api.stripe.com/v1/sources' === $uri)
            => $this->configureAuthorizeResponse($body),
            'GET' === $method && \str_contains($uri, 'https://api.stripe.com/v1/payment_intents/search')
            => $this->configureSearchResponse($uri),
            'GET' === $method && \str_contains($uri, 'https://api.stripe.com/v1/payment_intents/')
            => $this->configureRetrieveResponse($uri),
            default => new Response(),
        };
    }

    private function configurePaymentMethodResponse(string $requestBody): Response
    {
        foreach (StripePaymentMethodMockData::getData() as $dataSet) {
            if (\str_contains($requestBody, $dataSet['card'])) {
                $status = $dataSet['status'];
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($status, [], $responseBody);
            }
        }

        return $this->configureSourceResponse($requestBody);
    }

    private function configureAuthorizeResponse(string $requestBody): Response
    {
        foreach (StripeAuthorizeMockData::getData() as $dataSet) {
            if (\str_contains($requestBody, $dataSet['payment_method_id'])) {
                $status = $dataSet['status'];
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($status, [], $responseBody);
            }
        }

        return $this->configureSourceResponse($requestBody);
    }

    private function configureSearchResponse(string $uri): Response
    {
        foreach (StripeSearchMockData::getData() as $dataSet) {
            if (\str_contains($uri, $dataSet['merchant_transaction_id'])) {
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response(200, [], $responseBody);
            }
        }

        /** @var RequestInterface|MockObject $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Unknown merchant transaction id', $request);
    }

    private function configureRetrieveResponse(string $uri): Response
    {
        foreach (StripeRetrieveMockData::getData() as $dataSet) {
            if (\str_contains($uri, $dataSet['providerRefId'])) {
                $status = $dataSet['status'];
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($status, [], $responseBody);
            }
        }

        /** @var RequestInterface|MockObject $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Unknown provider ref id', $request);
    }

    private function configureSourceResponse(string $requestBody): Response
    {
        foreach (StripeSourceMockData::getData() as $dataSet) {
            if (\str_contains($requestBody, $dataSet['source'])) {
                $status = $dataSet['status'];
                $responseBody = \file_get_contents(
                    \dirname(__DIR__) . '/Http/MockData/ProviderBody/' . $dataSet['bodyFile']
                );

                return new Response($status, [], $responseBody);
            }
        }

        /** @var RequestInterface|MockObject $request */
        $request = \Mockery::spy(RequestInterface::class);

        throw new RequestException('Unknown card', $request);
    }
}
