<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiCheckoutController\TestData;

use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutItemType;

abstract class CheckoutCreateTestData
{
    /**
     * @return array<string, mixed>
     */
    public static function getTestData(): array
    {
        return [
            'with only mandatory parameters' => self::getBaseParams(),
            'with refId' => \array_merge(
                self::getBaseParams(),
                self::getRefIdParams()
            ),
            'with flow type' => \array_merge(
                self::getBaseParams(),
                self::getFlowType()
            ),
            'with revenue' => \array_merge(
                self::getBaseParams(),
                self::getIsRevenue()
            ),
            'with customer' => \array_merge(
                self::getBaseParams(),
                self::getCustomerParams()
            ),
            'with trip' => \array_merge(
                self::getBaseParams(),
                self::getTripParams()
            ),
            'with billing contact' => \array_merge(
                self::getBaseParams(),
                self::getBillingContactParameters()
            ),
            'with billing address' => \array_merge(
                self::getBaseParams(),
                self::getBillingAddressParameters()
            ),
            'with items' => \array_merge(
                self::getBaseParams(),
                self::getItems()
            ),
            'with amount diff items' => \array_merge(
                self::getBaseParams(),
                self::getAmountDiffItems()
            ),
            'without amount and with items' => \array_merge(
                self::getBaseParams(false),
                self::getItems()
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function getBaseParams(bool $withAmount = true): array
    {
        $params = [
            'locale' => 'uk_UA',
            'ip' => '46.189.144.108',
            'amount' => 10000,
            'currency' => 'EUR',
        ];

        if (!$withAmount) {
            unset($params['amount']);
        }

        return $params;
    }

    /**
     * @return array<string, mixed>
     */
    private static function getRefIdParams(): array
    {
        return [
            'ref_id' => '21932400-71e3-42db-9630-a19b72bd9a10',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function getFlowType(): array
    {
        return [
            'flow_type' => CheckoutFlowType::OFFLINE->value,
        ];
    }

    /**
     * @return array<string, bool>
     */
    private static function getIsRevenue(): array
    {
        return [
            'is_revenue' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function getCustomerParams(): array
    {
        return [
            'customer' => [
                'external_id' => 'e3b8a394-d384-437c-94c0-3fa1fa3eac1e',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function getTripParams(): array
    {
        return [
            'trip' => [
                'segments' => [
                    [
                        'departure_at' => '2022-06-25T15:43:00+08:00',
                        'origin' => 'LIS',
                        'destination' => 'KBP',
                    ],
                    [
                        'departure_at' => '2022-06-30T08:07:00+08:00',
                        'origin' => 'KBP',
                        'destination' => 'IST',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function getBillingContactParameters(): array
    {
        return [
            'billing_contact' => [
                'name' => 'Test Name',
                'phone' => '+380676293090',
                'email' => 'test@gmail.com',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function getBillingAddressParameters(): array
    {
        return [
            'billing_address' => [
                'line1' => 'some line 1',
                'line2' => 'some line 2',
                'city' => 'Kyiv',
                'state' => 'Kyiv',
                'country' => 'Ukraine',
                'zip' => '03035',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function getItems(): array
    {
        return [
            'items' => [
                [
                    'amount' => 5000.0,
                    'type' => CheckoutItemType::FLIGHT->value,
                    'description' => 'Ticket 123',
                ],
                [
                    'amount' => 1000.0,
                    'type' => CheckoutItemType::INSURANCE->value,
                    'description' => 'Protection 003',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function getAmountDiffItems(): array
    {
        return [
            'items' => [
                [
                    'amount' => -3000.0,
                    'amount_diff' => 1,
                    'type' => CheckoutItemType::FLIGHT->value,
                    'description' => 'Ticket 123',
                ],
                [
                    'amount' => 5000.0,
                    'type' => CheckoutItemType::INSURANCE->value,
                    'description' => 'Protection 003',
                ],
            ],
        ];
    }
}
