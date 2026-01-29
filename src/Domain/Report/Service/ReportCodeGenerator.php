<?php

declare(strict_types=1);

namespace App\Domain\Report\Service;

use Random\RandomException;

abstract class ReportCodeGenerator
{
    private const int LENGTH = 40;

    /**
     * @throws RandomException
     */
    public static function generate(): string
    {
        return \bin2hex(\random_bytes(self::LENGTH));
    }
}
