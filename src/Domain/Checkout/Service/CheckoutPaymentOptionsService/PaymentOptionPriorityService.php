<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService;

use App\Entity\Enum\PaymentOption;

abstract class PaymentOptionPriorityService
{
    public static function priority(PaymentOption $paymentOption): int
    {
        return match ($paymentOption) {
            PaymentOption::CARD_TOKEN => 5,
            PaymentOption::PAY_BY_BANK => 10,
            PaymentOption::CARD => 20,
            PaymentOption::CARD_TERMINAL => 40,
            PaymentOption::CARD_TOKEN_TERMINAL => 50,
            PaymentOption::AFFIRM => 60,
            PaymentOption::POINTS => 70,
            PaymentOption::DISCOUNT => 80,
            PaymentOption::VOUCHER => 90,
            PaymentOption::PROMO_CODE => 95,
            PaymentOption::WIRE_TRANSFER => 100,
        };
    }
}
