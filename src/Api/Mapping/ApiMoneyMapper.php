<?php

declare(strict_types=1);

namespace App\Api\Mapping;

use App\Domain\Helper\Money;

abstract class ApiMoneyMapper
{
    public static function toApiMoney(float $amount): int
    {
        return Money::toInt($amount);
    }

    public static function fromApiMoney(int $amount): float
    {
        return Money::toFloat($amount);
    }
}
