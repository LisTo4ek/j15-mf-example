<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum CheckoutStatus: string
{
    case CREATED = 'CREATED';
    case CANCELED = 'CANCELED';
    case INITIALIZED = 'INITIALIZED';
    case OK = 'OK';
    case FAILED = 'FAILED';
    case PENDING = 'PENDING';

    /**
     * @return array<string>
     */
    public static function getValues(): array
    {
        return \array_map(static fn (CheckoutStatus $status) => $status->value, self::cases());
    }
}
