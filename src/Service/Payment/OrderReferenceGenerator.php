<?php

declare(strict_types=1);

namespace App\Service\Payment;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\PaymentOption;

abstract class OrderReferenceGenerator
{
    public static function generate(CheckoutCharge $charge): string
    {
        $transactionId = $charge->getCheckout()->getId()->toRfc4122();
        $suffix = \sprintf('-%s', $charge->getId());

        return \substr($transactionId, 0, self::getLen($charge) - \strlen($suffix)) . $suffix;
    }

    private static function getLen(CheckoutCharge $charge): int
    {
        return match ($charge->getPaymentOption()) {
            PaymentOption::PAY_BY_BANK => 35,
            default => 36,
        };
    }
}
