<?php

declare(strict_types=1);

namespace App\Domain\Helper;

abstract class Comparator
{
    public static function same(mixed $a, mixed $b): bool
    {
        if ($a === null && $b === null) {
            return true;
        }

        if ($a instanceof \DateTimeInterface && $b instanceof \DateTimeInterface) {
            return $a->getTimestamp() === $b->getTimestamp();
        }

        return $a === $b;
    }

    public static function different(mixed $a, mixed $b): bool
    {
        return !self::same($a, $b);
    }
}
