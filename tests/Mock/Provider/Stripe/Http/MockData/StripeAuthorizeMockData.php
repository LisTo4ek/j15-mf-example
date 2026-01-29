<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Stripe\Http\MockData;

use Symfony\Component\HttpFoundation\Response;

abstract class StripeAuthorizeMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'incorrect cvv card' => [
            'payment_method_id' => 'pm_1PFzyfF3hofkH2gluEbxku64',
            'status' => Response::HTTP_PAYMENT_REQUIRED,
            'bodyFile' => 'StripeIncorrectCvvCardBody.json',
        ];

        yield 'amex success card' => [
            'payment_method_id' => 'pm_2PFzyfF3hofkH2gluEbxku99',
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeAmexSuccessCardBody.json',
        ];

        yield 'amex 3ds secure card' => [
            'payment_method_id' => 'pm_3PFzyfF3hofkH2gluEbxku88',
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeAmex3dsSecureCardBody.json',
        ];
    }
}
