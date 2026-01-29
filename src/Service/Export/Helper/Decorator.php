<?php

declare(strict_types=1);

namespace App\Service\Export\Helper;

use Symfony\Component\Uid\Uuid;

abstract class Decorator
{
    public static function decorate(mixed $value, string $dateFormat = 'Y-m-d H:i:s'): string|int|float
    {
        return match (true) {
            $value === null => '',
            \is_bool($value) => $value ? 'Yes' : 'No',
            $value instanceof \DateTimeInterface => $value->format($dateFormat),
            $value instanceof \BackedEnum => $value->value,
            $value instanceof \UnitEnum => $value->name,
            $value instanceof Uuid => $value->toRfc4122(),
            \is_array($value) => \implode(', ', $value),
            default => $value,
        };
    }
}
