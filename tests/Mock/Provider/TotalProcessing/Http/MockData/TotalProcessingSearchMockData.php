<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\TotalProcessing\Http\MockData;

use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingTotalProcessingProviderAndFoundTransactionFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingTotalProcessingProviderAndNotFoundTransactionFixture;

abstract class TotalProcessingSearchMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'not found transaction' => [
            'merchant_transaction_id' => \urlencode(
                ChargeWithStatusPendingTotalProcessingProviderAndNotFoundTransactionFixture::PROVIDER_TRANSACTION_ID
            ),
            'bodyFile' => 'TPSearchNotFoundBody.json',
            'statusCode' => 404,
        ];

        yield 'found transaction' => [
            'merchant_transaction_id' => \urlencode(
                ChargeWithStatusPendingTotalProcessingProviderAndFoundTransactionFixture::PROVIDER_TRANSACTION_ID
            ),
            'bodyFile' => 'TPSearchFoundBody.json',
            'statusCode' => 200,
        ];
    }
}
