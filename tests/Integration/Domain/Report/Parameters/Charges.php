<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Report\Parameters;

abstract class Charges
{
    public static function full(): array
    {
        return [
            'filter' => [
                'chargeId' => 1,
                'checkoutId' => 'checkout',
                'merchantId' => 'merchantId',
                'tripId' => 'tripId',
                'providerRefId' => 'providerRefId',
                'createdFrom' => '2024-01-31T00:15:10+00:00',
                'createdTo' => '2024-12-31T23:59:59+00:00',
                'updatedFrom' => '2022-07-31T00:15:10+00:00',
                'updatedTo' => '2025-03-02T00:15:22+00:00',
                'chargeTypes' => ['PAYMENT'],
                'chargeStatuses' => ['AUTHORIZED', 'OK'],
                'providers' => ['amex', 'stripe'],
                'paymentOptions' => ['CARD_TOKEN', 'CARD'],
                'currencies' => ['USD'],
                'amountFrom' => 1.0,
                'amountTo' => 500.0,
            ],
            'sorting' => [
                'sortBy' => 'id',
                'sortDir' => false,
            ],
        ];
    }

    public static function empty(): array
    {
        return [
            'filter' => [
                'chargeId' => null,
                'checkoutId' => null,
                'merchantId' => null,
                'tripId' => null,
                'providerRefId' => null,
                'createdFrom' => null,
                'createdTo' => null,
                'updatedFrom' => null,
                'updatedTo' => null,
                'chargeTypes' => null,
                'chargeStatuses' => null,
                'providers' => null,
                'paymentOptions' => null,
                'currencies' => null,
                'amountFrom' => null,
                'amountTo' => null,
            ],
            'sorting' => [
                'sortBy' => 'id',
                'sortDir' => true,
            ],
        ];
    }
}
