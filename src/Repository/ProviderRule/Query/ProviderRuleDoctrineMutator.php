<?php

declare(strict_types=1);

namespace App\Repository\ProviderRule\Query;

use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Repository\EntityDoctrineMutator;

class ProviderRuleDoctrineMutator extends EntityDoctrineMutator
{
    public function withProvider(Provider $value): self
    {
        $this->qb->andWhere($this->alias('provider') . ' = :provider')
            ->setParameter('provider', $value);

        return $this;
    }

    public function withPaymentOption(PaymentOption $value): self
    {
        $this->qb->andWhere($this->alias('paymentOption') . ' = :paymentOption')
            ->setParameter('paymentOption', $value);

        return $this;
    }

    public function withPaymentCurrency(?Currency $value, bool $strict = false): self
    {
        $f = $this->alias('paymentCurrency');
        if ($value) {
            $nullSql = $strict ? '' : \sprintf('%s IS NULL OR ', $f);
            $this->qb->andWhere(\sprintf('%s%s = :paymentCurrency', $nullSql, $f))
                ->setParameter('paymentCurrency', $value);
        } else {
            $this->qb->andWhere(\sprintf('%s IS NULL', $f));
        }

        return $this;
    }

    public function withChargeType(CheckoutChargeType $value): self
    {
        $this->qb->andWhere($this->alias('chargeType') . ' = :chargeType')
            ->setParameter('chargeType', $value);

        return $this;
    }

    public function withCardBrand(?CardBrand $value, bool $strict = false): self
    {
        $f = $this->alias('cardBrand');
        if ($value) {
            $nullSql = $strict ? '' : \sprintf('%s IS NULL OR ', $f);
            $this->qb->andWhere(\sprintf('%s%s = :cardBrand', $nullSql, $f))
                ->setParameter('cardBrand', $value);
        } else {
            $this->qb->andWhere(\sprintf('%s IS NULL', $f));
        }

        return $this;
    }

    public function withCheckoutFlowType(?CheckoutFlowType $value, bool $strict = false): self
    {
        $f = $this->alias('checkoutFlowType');
        if ($value) {
            $nullSql = $strict ? '' : \sprintf('%s IS NULL OR ', $f);
            $this->qb->andWhere(\sprintf('%s%s = :checkoutFlowType', $nullSql, $f))
                ->setParameter('checkoutFlowType', $value);
        } else {
            $this->qb->andWhere(\sprintf('%s IS NULL', $f));
        }

        return $this;
    }

    public function withIsRevenue(?bool $value): self
    {
        $f = $this->alias('isRevenue');
        if ($value !== null) {
            $this->qb->andWhere(\sprintf('%s IS NULL OR %s = :isRevenue', $f, $f))
                ->setParameter('isRevenue', $value);
        } else {
            $this->qb->andWhere(\sprintf('%s IS NULL', $f));
        }

        return $this;
    }

    public function withAmount(float $value): self
    {
        $f = $this->alias('minAmount');
        $this->qb->andWhere(\sprintf('%s IS NULL OR %s <= :minAmount', $f, $f))
            ->setParameter('minAmount', $value);

        $f = $this->alias('maxAmount');
        $this->qb->andWhere(\sprintf('%s IS NULL OR %s >= :maxAmount', $f, $f))
            ->setParameter('maxAmount', $value);

        return $this;
    }

    public function onlyActive(): self
    {
        $this->qb->andWhere($this->alias('active') . ' = :active')
            ->setParameter('active', true);

        return $this;
    }
}
