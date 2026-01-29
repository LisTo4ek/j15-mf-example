<?php

declare(strict_types=1);

namespace App\Domain\Common\Enum;

interface SortFieldsEnumInterface
{
    /**
     * @return array<string>
     */
    public static function getValues(): array;
}
