<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Provider;

abstract class CheckoutChargeFactory
{
    public static function create(
        CheckoutPayment $checkoutPayment,
        float $amount,
        ?Provider $provider = null,
        CheckoutChargeType $type = CheckoutChargeType::PAYMENT,
    ): CheckoutCharge {
        return new CheckoutCharge($checkoutPayment, $amount, $provider, $type);
    }
}
