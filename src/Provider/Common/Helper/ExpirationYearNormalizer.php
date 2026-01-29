<?php

declare(strict_types=1);

namespace App\Provider\Common\Helper;

abstract class ExpirationYearNormalizer
{
    public static function normalizer(string $expYear): string
    {
        return \strlen($expYear) === 2 ? \sprintf('20%s', $expYear) : $expYear;
    }
}
