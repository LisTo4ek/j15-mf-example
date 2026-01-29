<?php

declare(strict_types=1);

namespace App\Provider\Common\Helper;

abstract class CardholderNameExtractor
{
    /**
     * @return array{string, string}
     */
    public static function extract(?string $cardholderName): array
    {
        $emptyResult = [$cardholderName, $cardholderName];

        try {
            $result = \explode(' ', $cardholderName ?? '', 2);
        } catch (\TypeError) {
            $result = $emptyResult;
        }

        if (\count($result) < 2) {
            $result = $emptyResult;
        }

        return [$result[0], $result[1]];
    }
}
