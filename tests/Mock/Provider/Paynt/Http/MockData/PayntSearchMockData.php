<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Paynt\Http\MockData;

use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingPayntProviderAndFoundTransactionFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingPayntProviderAndNotFoundTransactionFixture;

abstract class PayntSearchMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'not found transaction' => [
            'merchant_transaction_id' => \urlencode(
                ChargeWithStatusPendingPayntProviderAndNotFoundTransactionFixture::PROVIDER_TRANSACTION_ID
            ),
            'bodyFile' => 'PayntSearchNotFoundBody.json',
            'statusCode' => 404,
        ];

        yield 'found transaction' => [
            'merchant_transaction_id' => \urlencode(
                ChargeWithStatusPendingPayntProviderAndFoundTransactionFixture::PROVIDER_TRANSACTION_ID
            ),
            'bodyFile' => 'PayntSearchFoundBody.json',
            'statusCode' => 200,
        ];
    }
}
