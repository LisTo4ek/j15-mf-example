<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Stripe\Http\MockData;

use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionCardTerminalFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithStripeIncorrectCvvCardFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class StripeSourceMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'incorrect cvv card' => [
            'source' => CheckoutPaymentWithStripeIncorrectCvvCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_PAYMENT_REQUIRED,
            'bodyFile' => 'StripeIncorrectCvvCardBody.json',
        ];

        yield 'amex success card terminal' => [
            'source' => 'pi_3LsjjlF3hofkH2gl1S5uGzsr',
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeAmexSuccessCardTerminalBody.json',
        ];

        yield 'amex 3ds secure card' => [
            'source' => CheckoutPaymentWithStripeIncorrectCvvCardFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeAmex3dsSecureCardBody.json',
        ];

        yield 'amex 3ds secure card' => [
            'source' => CheckoutPaymentWithPaymentOptionCardTerminalFixture::CARD_NUMBER,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeAmexSuccessCardTerminalBody.json',
        ];
    }
}
