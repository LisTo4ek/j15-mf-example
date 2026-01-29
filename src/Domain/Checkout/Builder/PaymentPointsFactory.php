<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\PaymentPoints;

abstract class PaymentPointsFactory
{
    public static function create(string $type, int $quantity): PaymentPoints
    {
        return new PaymentPoints($type, $quantity);
    }
}
