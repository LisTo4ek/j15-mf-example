<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CardValidation;

abstract class CardValidationAmountGenerator
{
    private const MIN_AMOUNT = 1.0;
    private const MAX_AMOUNT = 2.0;

    public static function generate(): float
    {
        $amount = self::MIN_AMOUNT + \lcg_value() * (self::MAX_AMOUNT - self::MIN_AMOUNT);

        return \round($amount, 2);
    }
}
