<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\TotalProcessing\Http\MockData;

use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPDiscoverInvalidCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPMastercard3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPMastercardSuccessfulCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPVisa3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithTPVisaSuccessfulCardFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class TotalProcessingThree3DSMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'visa successful frictionless authentication card' => [
            'card' => CheckoutPaymentWithTPVisaSuccessfulCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPVisaSuccessfulFrictionlessThree3DSBody.json',
        ];
        yield 'visa 3ds secure card' => [
            'card' => CheckoutPaymentWithTPVisa3dsSecureCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPVisa3dsSecureThree3DSBody.json',
        ];
        yield 'mastercard successful frictionless authentication card' => [
            'card' => CheckoutPaymentWithTPMastercardSuccessfulCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPMastercardSuccessfulThree3DSBody.json',
        ];
        yield 'mastercard 3ds secure card' => [
            'card' => CheckoutPaymentWithTPMastercard3dsSecureCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPMastercard3dsSecureThree3DSBody.json',
        ];
        yield 'invalid card' => [
            'card' => CheckoutPaymentWithTPDiscoverInvalidCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPInvalidCardThree3DSBody.json',
        ];
        yield 'found card' => [
            'card' => CheckoutPaymentWithPaymentOptionCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'TPInvalidCardThree3DSBody.json',
        ];
    }
}
