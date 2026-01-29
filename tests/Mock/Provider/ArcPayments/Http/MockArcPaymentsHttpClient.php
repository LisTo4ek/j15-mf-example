<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\ArcPayments\Http;

use App\Provider\ArcPayments\Http\ArcPaymentsHttpClient;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndArcPaymentsProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndArcPaymentsProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndArcPaymentsProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithArcPaymentsProviderAnd3DSCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithArcPaymentsProviderFailedCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithArcPaymentsProviderWithout3DSCardFixture;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\ResponseInterface;

final class MockArcPaymentsHttpClient extends ArcPaymentsHttpClient
{
    /**
     * @param array<string, mixed> $headers
     * @param string|array<string, mixed>|null $body
     */
    public function request(
        mixed $method,
        mixed $uri,
        array $headers = [],
        mixed $body = null,
        mixed $protocolVersion = '1.1',
    ): ResponseInterface {
        return match (true) {
            'PUT' === $method && \str_contains($body, 'INITIATE_AUTHENTICATION')
            => $this->configureInitiateAuthenticationResponse($body),
            'PUT' === $method && \str_contains($body, 'AUTHENTICATE_PAYER')
            => $this->configureAuthenticatePayerResponse($body),
            'PUT' === $method && \str_contains($body, 'PAY')
            => $this->configureCaptureResponse($body),
            'PUT' === $method && \str_contains($body, 'VOID')
            => $this->configureVoidResponse($body),
            'PUT' === $method && \str_contains($body, 'REFUND')
            => $this->configureRefundResponse($body),
            'GET' === $method => $this->configureSearchResponse($uri),
            default => new Response()
        };
    }

    private function configureInitiateAuthenticationResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains($body, CheckoutPaymentWithArcPaymentsProviderAnd3DSCardFixture::CARD_NUMBER)
            => \file_get_contents($path . 'ArcPaymentsInitializeWith3DSResponseBody.json'),
            \str_contains($body, CheckoutPaymentWithArcPaymentsProviderWithout3DSCardFixture::CARD_NUMBER)
            => \file_get_contents($path . 'ArcPaymentsInitializeWithout3DSResponseBody.json'),
            \str_contains($body, CheckoutPaymentWithArcPaymentsProviderFailedCardFixture::CARD_NUMBER)
            => \file_get_contents($path . 'ArcPaymentsInitializeWith3DSResponseBody.json'),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function configureAuthenticatePayerResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        [$code, $responseBody] = match (true) {
            \str_contains($body, CheckoutPaymentWithArcPaymentsProviderAnd3DSCardFixture::CARD_NUMBER) => [
                200,
                \file_get_contents($path . 'ArcPaymentsAuthenticatePayer3DSResponseBody.json'),
            ],
            \str_contains($body, CheckoutPaymentWithArcPaymentsProviderFailedCardFixture::CARD_NUMBER) => [
                400,
                \file_get_contents($path . 'ArcPaymentsAuthenticatePayerFailedResponseBody.json'),
            ],
            default => ''
        };

        return new Response($code, [], $responseBody);
    }

    private function configureCaptureResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains(
                $body,
                ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture::PROVIDER_TRANSACTION_REF_ID
            ) => \file_get_contents($path . 'ArcPaymentsCapture3DSResponseBody.json'),
            \str_contains(
                $body,
                ChargeWithStatusAuthorizedAndArcPaymentsProviderWithout3DSCardFixture::PROVIDER_TRANSACTION_REF_ID
            ) => \file_get_contents($path . 'ArcPaymentsCaptureWithout3DSResponseBody.json'),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function configureVoidResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains($body, ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture::PROVIDER_REF_ID),
            \str_contains(
                $body,
                '1ee7fc40-0bad-6694-aa65-b33910dbd2c4'
            ) => \file_get_contents(
                $path . 'ArcPaymentsVoidResponseBody.json'
            ),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function configureRefundResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains($body, ChargeWithStatusAuthorizedAndArcPaymentsProvider3DSCardFixture::PROVIDER_REF_ID)
            => \file_get_contents(
                $path . 'ArcPaymentsRefundResponseBody.json'
            ),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function configureSearchResponse(string $uri): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains(
                $uri,
                ChargeWithStatusPendingAndArcPaymentsProvider3DSCardFixture::PROVIDER_TRANSACTION_REF_ID
            ) => \file_get_contents(
                $path . 'ArcPaymentsRetrieve3DSResponseBody.json'
            ),
            \str_contains(
                $uri,
                ChargeWithStatusPendingAndArcPaymentsProviderWithout3DSCardFixture::PROVIDER_TRANSACTION_REF_ID
            ) => \file_get_contents(
                $path . 'ArcPaymentsRetrieveWithout3DSResponseBody.json'
            ),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function path(): string
    {
        return \dirname(__DIR__) . '/Http/MockData/ProviderBody/';
    }
}
