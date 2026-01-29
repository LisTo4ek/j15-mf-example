<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum CheckoutFlowType: string
{
    case ONLINE = 'online';
    case OFFLINE = 'offline';
    case B2B = 'b2b';
    case BET = 'bet';

    /**
     * @return array<string>
     */
    public static function getValues(): array
    {
        return \array_map(static fn (CheckoutFlowType $flowType) => $flowType->value, self::cases());
    }
}
