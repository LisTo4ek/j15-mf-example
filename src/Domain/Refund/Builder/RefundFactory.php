<?php

declare(strict_types=1);

namespace App\Domain\Refund\Builder;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;

abstract class RefundFactory
{
    public static function create(Checkout $checkout, CheckoutCharge $charge, float $amount, Provider $provider): Refund
    {
        return new Refund($checkout, $charge, $amount, $provider);
    }
}
