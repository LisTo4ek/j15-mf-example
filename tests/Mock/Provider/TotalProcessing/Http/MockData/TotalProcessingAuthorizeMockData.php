<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\TotalProcessing\Http\MockData;

use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPDiscoverInvalidCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPMastercard3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPMastercardSuccessfulCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPVisa3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPVisaSuccessfulCardFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class TotalProcessingAuthorizeMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'visa successful frictionless authentication card' => [
            'card' => CheckoutPaymentWithTPVisaSuccessfulCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPVisaSuccessfulFrictionlessAuthenticationBody.json',
        ];
        yield 'visa 3ds secure card' => [
            'card' => CheckoutPaymentWithTPVisa3dsSecureCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPVisa3dsSecureBody.json',
        ];
        yield 'mastercard successful frictionless authentication card' => [
            'card' => CheckoutPaymentWithTPMastercardSuccessfulCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPMastercardSuccessfulBody.json',
        ];
        yield 'mastercard 3ds secure card' => [
            'card' => CheckoutPaymentWithTPMastercard3dsSecureCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPMastercard3dsSecureBody.json',
        ];
        yield 'invalid card' => [
            'card' => CheckoutPaymentWithTPDiscoverInvalidCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPInvalidCardBody.json',
        ];
    }
}
