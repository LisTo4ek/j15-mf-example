<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Amex\Http;

use App\Provider\Amex\Http\AmexHttpClient;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAmexProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndAmexProvider3DSCardFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndAmexProviderWithout3DSCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithAmexProviderAnd3DSCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithAmexProviderFailedCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithAmexProviderWithout3DSCardFixture;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\ResponseInterface;

final class MockAmexHttpClient extends AmexHttpClient
{
    /**
     * @param array<string, string> $headers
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
            'PUT' === $method && \str_contains($body, 'AUTHORIZE')
            => $this->configureAuthorizeResponse($body),
            'PUT' === $method && \str_contains($body, 'CAPTURE')
            => $this->configureCaptureResponse($body),
            'PUT' === $method && \str_contains($body, 'VOID')
            => $this->configureVoidResponse($body),
            'PUT' === $method && \str_contains($body, 'REFUND')
            => $this->configureRefundResponse($body),
            'GET' === $method
            => $this->configureSearchResponse($uri),
            default => new Response()
        };
    }

    private function configureInitiateAuthenticationResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains($body, CheckoutPaymentWithAmexProviderAnd3DSCardFixture::CARD_NUMBER)
            => \file_get_contents($path . 'AmexInitializeWith3DSResponseBody.json'),
            \str_contains($body, CheckoutPaymentWithAmexProviderWithout3DSCardFixture::CARD_NUMBER)
            => \file_get_contents($path . 'AmexInitializeWithout3DSResponseBody.json'),
            \str_contains($body, CheckoutPaymentWithAmexProviderFailedCardFixture::CARD_NUMBER)
            => \file_get_contents($path . 'AmexInitializeWith3DSResponseBody.json'),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function configureAuthenticatePayerResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        [$code, $responseBody] = match (true) {
            \str_contains($body, CheckoutPaymentWithAmexProviderAnd3DSCardFixture::CARD_NUMBER) => [
                200,
                \file_get_contents($path . 'AmexAuthenticatePayer3DSResponseBody.json'),
            ],
            \str_contains($body, CheckoutPaymentWithAmexProviderFailedCardFixture::CARD_NUMBER) => [
                400,
                \file_get_contents($path . 'AmexAuthenticatePayerFailedResponseBody.json'),
            ],
            default => ''
        };

        return new Response($code, [], $responseBody);
    }

    private function configureAuthorizeResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains($body, CheckoutPaymentWithAmexProviderAnd3DSCardFixture::CARD_NUMBER)
            => \file_get_contents($path . 'AmexAuthorize3DSResponseBody.json'),
            \str_contains($body, CheckoutPaymentWithAmexProviderWithout3DSCardFixture::CARD_NUMBER)
            => \file_get_contents($path . 'AmexAuthorizeWithout3DSResponseBody.json'),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function configureCaptureResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains(
                $body,
                ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::PROVIDER_REF_ID
            ) => \file_get_contents($path . 'AmexCapture3DSResponseBody.json'),
            \str_contains(
                $body,
                ChargeWithStatusAuthorizedAndAmexProviderWithout3DSCardFixture::PROVIDER_REF_ID
            ) => \file_get_contents($path . 'AmexCaptureWithout3DSResponseBody.json'),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function configureVoidResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains($body, ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::PROVIDER_REF_ID),
            \str_contains($body, '1ee7fc40-0bad-6694-aa65-b33910dbd2c4') => \file_get_contents(
                $path . 'AmexVoidResponseBody.json'
            ),
            \str_contains($body, 'e8f7dbfc-dbc2-405d-905c-e474ecde9406') => \file_get_contents(
                $path . 'AmexVoidResponseBody.json'
            ),
            default => ''
        };

        return new Response(200, [], $responseBody);
    }

    private function configureRefundResponse(string $body): ResponseInterface
    {
        $path = $this->path();
        $responseBody = match (true) {
            \str_contains(
                $body,
                ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::PROVIDER_REF_ID
            ) => \file_get_contents(
                $path . 'AmexRefundResponseBody.json'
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
                ChargeWithStatusPendingAndAmexProvider3DSCardFixture::PROVIDER_TRANSACTION_REF_ID
            ) => \file_get_contents(
                $path . 'AmexRetrieve3DSResponseBody.json'
            ),
            \str_contains(
                $uri,
                ChargeWithStatusPendingAndAmexProviderWithout3DSCardFixture::PROVIDER_TRANSACTION_REF_ID
            ) => \file_get_contents(
                $path . 'AmexRetrieveWithout3DSResponseBody.json'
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
