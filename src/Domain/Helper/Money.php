<?php

declare(strict_types=1);

namespace App\Domain\Helper;

abstract class Money
{
    public const DECIMALS = 2;

    public static function toInt(float|int $value): int
    {
        return (int) \round($value * \pow(10, self::DECIMALS));
    }

    public static function toFloat(float|int $value): float
    {
        return \round($value / \pow(10, self::DECIMALS), self::DECIMALS);
    }

    public static function equals(float|int $a, float|int $b): bool
    {
        return self::toInt($a) === self::toInt($b);
    }

    public static function multiply(float|int $a, float|int $b): float
    {
        return \round($a * $b, self::DECIMALS);
    }
}
