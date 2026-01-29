<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Paynt\Http\MockData;

use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPayntDiscoverInvalidCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPayntMastercard3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPayntMastercardSuccessfulCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPayntVisa3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPayntVisaSuccessfulCardFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class PayntThree3DSMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'visa successful frictionless authentication card' => [
            'card' => CheckoutPaymentWithPayntVisaSuccessfulCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'PayntVisaSuccessfulFrictionlessThree3DSBody.json',
        ];
        yield 'visa 3ds secure card' => [
            'card' => CheckoutPaymentWithPayntVisa3dsSecureCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'PayntVisa3dsSecureThree3DSBody.json',
        ];
        yield 'mastercard successful frictionless authentication card' => [
            'card' => CheckoutPaymentWithPayntMastercardSuccessfulCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'PayntMastercardSuccessfulThree3DSBody.json',
        ];
        yield 'mastercard 3ds secure card' => [
            'card' => CheckoutPaymentWithPayntMastercard3dsSecureCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'PayntMastercard3dsSecureThree3DSBody.json',
        ];
        yield 'invalid card' => [
            'card' => CheckoutPaymentWithPayntDiscoverInvalidCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'PayntInvalidCardThree3DSBody.json',
        ];
    }
}
