<?php

declare(strict_types=1);

namespace App\Domain\Helper;

abstract class StringValueConverter
{
    public static function emptyToNull(?string $value): ?string
    {
        return !empty($value) ? $value : null;
    }

    public static function maxLen(?string $value, int $len): ?string
    {
        if (!$value) {
            return null;
        }

        return \mb_substr($value, 0, $len);
    }
}
