<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Stripe\Http\MockData;

use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithStripeAmex3dsSecureCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithStripeAmexSuccessCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithStripeIncorrectCvvCardFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithStripeInvalidCardFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class StripePaymentMethodMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'incorrect cvv card' => [
            'card' => CheckoutPaymentWithStripeIncorrectCvvCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeIncorrectCvvPaymentMethodBody.json',
        ];

        yield 'amex success card' => [
            'card' => CheckoutPaymentWithStripeAmexSuccessCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeAmexSuccessCardBody.json',
        ];

        yield 'amex 3ds secure card' => [
            'card' => CheckoutPaymentWithStripeAmex3dsSecureCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'Stripe3DSPaymentMethodBody.json',
        ];

        yield 'incorrect card' => [
            'card' => CheckoutPaymentWithStripeInvalidCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeInvalidCardPaymentMethodBody.json',
        ];
    }
}
