<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum IdempotencyKeyEntityName: string
{
    case CHECKOUT = 'CHECKOUT';
    case REFUND = 'REFUND';

    public function isCheckout(): bool
    {
        return $this === self::CHECKOUT;
    }

    public function isRefund(): bool
    {
        return $this === self::REFUND;
    }
}
