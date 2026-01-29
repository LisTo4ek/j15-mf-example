<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;

abstract class CheckoutFactory
{
    public static function create(
        ?string $refId,
        string $locale,
        string $ip,
        string $userAgent,
        float $amount,
        Currency $currency,
        ?CheckoutFlowType $flowType,
        ?bool $isRevenue,
        ?string $pqId,
    ): Checkout {
        return new Checkout(
            refId: $refId,
            locale: $locale,
            ip: $ip,
            userAgent: $userAgent,
            amount: $amount,
            currency: $currency,
            flowType: $flowType,
            isRevenue: $isRevenue,
            pqId: $pqId,
        );
    }
}
