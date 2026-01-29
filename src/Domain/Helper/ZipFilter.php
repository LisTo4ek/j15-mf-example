<?php

declare(strict_types=1);

namespace App\Domain\Helper;

abstract class ZipFilter
{
    private const MAX_LEN = 10;

    public static function filter(string $value): string
    {
        $value = \trim(\strtoupper($value));

        return \substr($value, 0, self::MAX_LEN);
    }
}
