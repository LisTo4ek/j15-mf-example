<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Stripe\Http\MockData;

use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStipeAndFoundTransactionProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStipeAndNotFoundTransactionProviderFixture;

abstract class StripeSearchMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'not found transaction' => [
            'merchant_transaction_id' => \urlencode(
                ChargeWithStatusPendingAndStipeAndNotFoundTransactionProviderFixture::PROVIDER_TRANSACTION_ID
            ),
            'bodyFile' => 'StripeSearchNotFoundBody.json',
        ];

        yield 'found transaction' => [
            'merchant_transaction_id' => \urlencode(
                ChargeWithStatusPendingAndStipeAndFoundTransactionProviderFixture::PROVIDER_TRANSACTION_ID
            ),
            'bodyFile' => 'StripeSearchFoundBody.json',
        ];
    }
}
