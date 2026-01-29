<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\Enum\CheckoutItemType;

abstract class CheckoutItemFactory
{
    public static function create(
        Checkout $checkout,
        CheckoutItemType $type,
        float $amount,
        string $description,
        bool $amountDiff,
    ): CheckoutItem {
        return new CheckoutItem(
            $checkout,
            $type,
            $amount,
            $description,
            $amountDiff,
        );
    }
}
