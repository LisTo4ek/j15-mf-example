<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\PaymentPromoCode;

class PaymentPromoCodeFactory
{
    public static function create(string $code): PaymentPromoCode
    {
        return new PaymentPromoCode($code);
    }
}
