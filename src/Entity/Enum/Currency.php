<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum Currency: string
{
    case GBP = 'GBP';
    case EUR = 'EUR';
    case USD = 'USD';
    case UAH = 'UAH';

    /**
     * @return array<string, self>
     */
    public static function getTitles(): array
    {
        $titles = [];
        foreach (self::cases() as $case) {
            $titles[$case->name] = $case;
        }

        return $titles;
    }

    /**
     * @return array<int, string>
     */
    public static function getValues(): array
    {
        return \array_map(static fn (Currency $currency) => $currency->value, self::cases());
    }
}
