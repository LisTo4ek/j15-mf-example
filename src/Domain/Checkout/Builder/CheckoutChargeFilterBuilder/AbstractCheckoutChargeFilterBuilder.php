<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder;

use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;

abstract class AbstractCheckoutChargeFilterBuilder
{
    final protected function __construct(
        protected CheckoutChargeDoctrineMutator $mutator,
    ) {
    }

    public static function create(CheckoutChargeDoctrineMutator $mutator): static
    {
        return new static($mutator);
    }

    public function getResult(): CheckoutChargeDoctrineMutator
    {
        return $this->mutator;
    }
}
