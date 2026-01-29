<?php

declare(strict_types=1);

namespace App\Domain\Service;

use Symfony\Component\Uid\Uuid;

abstract class DoctrineUuidNormalizer
{
    /**
     * @param string|Uuid|array<string|Uuid> $values
     *
     * @return array<string>|string
     */
    public static function normalize(string|Uuid|array $values): array|string
    {
        if (\is_array($values)) {
            return \array_map(
                static function (string|Uuid $value) {
                    return self::normalizeValue($value);
                },
                $values
            );
        }

        return self::normalizeValue($values);
    }

    private static function normalizeValue(string|Uuid $value): string
    {
        if (\is_string($value)) {
            try {
                return Uuid::fromString($value)->toBinary();
            } catch (\Throwable) {
                return '';
            }
        }

        return $value->toBinary();
    }
}
