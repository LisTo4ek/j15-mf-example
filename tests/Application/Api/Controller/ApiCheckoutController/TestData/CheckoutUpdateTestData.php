<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiCheckoutController\TestData;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\PaymentOption;

abstract class CheckoutUpdateTestData
{
    /**
     * @return array<string, mixed>
     */
    public static function getTestData(): array
    {
        return [
            'with payments' => static::getPayments(),
            'with trip' => self::getTripParams(),
            'with billing contact' => self::getBillingContactParameters(),
            'with billing address' => self::getBillingAddressParameters(),
            'with items' => self::getItems(),
            'with amount diff items' => self::getAmountDiffItems(),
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
                        'departure_at' => '2023-06-25T15:43:00+08:00',
                        'origin' => 'KBP',
                        'destination' => 'LIS',
                    ],
                    [
                        'departure_at' => '2023-06-30T08:07:00+08:00',
                        'origin' => 'LIS',
                        'destination' => 'GFK',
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
                'name' => 'Updated test Name',
                'phone' => 'updated phone',
                'email' => 'updated_test@gmail.com',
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
                'line1' => 'updated some line 1',
                'line2' => 'updated some line 2',
                'city' => 'new Kyiv',
                'state' => 'new Kyiv',
                'country' => 'new Ukraine',
                'zip' => '99999',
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
                    'amount' => 10000.0,
                    'type' => CheckoutItemType::FLIGHT->value,
                    'description' => 'updated ticket 123',
                ],
                [
                    'amount' => 3000.0,
                    'type' => CheckoutItemType::INSURANCE->value,
                    'description' => 'updated protection 003',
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
                    'amount' => -1000.0,
                    'amount_diff' => true,
                    'type' => CheckoutItemType::FLIGHT->value,
                    'description' => 'updated ticket 123',
                ],
                [
                    'amount' => 3000.0,
                    'type' => CheckoutItemType::INSURANCE->value,
                    'description' => 'updated protection 003',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function getPayments(): array
    {
        return [
            'payments' => [
                [
                    'payment_option' => PaymentOption::CARD->value,
                    'amount' => 5000.0,
                    'card_details' => [
                        'cardholder_name' => 'Test cardholder',
                        'card_number' => '4242424242424242',
                        'card_exp_month' => '03',
                        'card_exp_year' => '25',
                        'card_security_code' => '123',
                        'card_brand' => CardBrand::VISA,
                        'last_4_digits' => '4242',
                    ],
                ],
                [
                    'payment_option' => PaymentOption::POINTS->value,
                    'points_details' => [
                        'quantity' => 51000,
                        'type' => 'amex',
                    ],
                ],
                [
                    'payment_option' => PaymentOption::AFFIRM->value,
                    'amount' => 1800.0,
                    'affirm_details' => [
                        'order_id' => 'e6a017b7-a090-47f8-bf52-d56983229115',
                        'checkout_id' => 'QHOEX15KE2H7FO6S',
                    ],
                ],
                [
                    'payment_option' => PaymentOption::CARD_TERMINAL->value,
                    'amount' => 5000.0,
                    'card_details' => [
                        'cardholder_name' => 'Test cardholder',
                        'card_number' => '4242424242424242',
                        'card_exp_month' => '03',
                        'card_exp_year' => '25',
                        'card_security_code' => '123',
                        'card_brand' => CardBrand::VISA,
                        'last_4_digits' => '4242',
                    ],
                ],
                [
                    'payment_option' => PaymentOption::WIRE_TRANSFER->value,
                    'amount' => 100.0,
                ],
                [
                    'payment_option' => PaymentOption::DISCOUNT->value,
                    'amount' => 10.0,
                ],
                [
                    'payment_option' => PaymentOption::VOUCHER->value,
                    'amount' => 20.0,
                    'voucher_details' => [
                        'code' => 'Test',
                    ],
                ],
                [
                    'payment_option' => PaymentOption::PROMO_CODE->value,
                    'amount' => 10.0,
                    'promo_code_details' => [
                        'code' => 'test_promo_code',
                    ],
                ],
                [
                    'payment_option' => PaymentOption::PAY_BY_BANK->value,
                    'amount' => 100.0,
                ],
            ],
        ];
    }
}
