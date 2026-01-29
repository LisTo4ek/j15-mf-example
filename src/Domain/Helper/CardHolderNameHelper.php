<?php

declare(strict_types=1);

namespace App\Domain\Helper;

abstract class CardHolderNameHelper
{
    /**
     * @return array{string, string}
     */
    public static function extractFirstnameLastname(string $cardholderName): array
    {
        [$firstName, $lastName] = \array_pad(\preg_split('/\s+/', \trim($cardholderName)), 2, null);

        return [$firstName ?? '', $lastName ?? $firstName ?? ''];
    }
}
