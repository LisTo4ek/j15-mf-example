<?php

declare(strict_types=1);

namespace App\Tests\Mock\Service\Erp\Http\MockData;

use App\Tests\DataFixtures\Checkout\CheckoutWithStatusInitializedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\CheckoutPayment\CheckoutPaymentWithPaymentOptionAffirmFailedFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class ErpMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'found data' => [
            'trip_id' => CheckoutWithStatusInitializedAndCurrencyUsdFixture::REF_ID,
            'statusCode' => Response::HTTP_OK,
            'bodyFile' => 'ErpSuccessfulTripInfoBody.json',
        ];

        yield 'empty data' => [
            'trip_id' => '',
            'statusCode' => Response::HTTP_OK,
            'bodyFile' => 'ErpEmptyTripInfoBody.json',
        ];
    }
}
