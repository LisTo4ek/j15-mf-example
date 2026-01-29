<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Affirm\Http\MockData;

use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionAffirmFailedFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionAffirmFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class AffirmAuthorizeMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'successful authorization' => [
            'transaction_id' => CheckoutPaymentWithPaymentOptionAffirmFixture::AFFIRM_CHECKOUT_ID,
            'statusCode' => Response::HTTP_OK,
            'bodyFile' => 'AffirmSuccessfulAuthorizedBody.json',
        ];
        yield 'failed authorization' => [
            'transaction_id' => CheckoutPaymentWithPaymentOptionAffirmFailedFixture::AFFIRM_CHECKOUT_ID,
            'statusCode' => Response::HTTP_NOT_FOUND,
            'bodyFile' => 'AffirmFailedAuthorizedBody.json',
        ];
    }
}
