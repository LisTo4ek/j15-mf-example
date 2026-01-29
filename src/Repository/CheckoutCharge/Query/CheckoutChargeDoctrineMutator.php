<?php

declare(strict_types=1);

namespace App\Repository\CheckoutCharge\Query;

use App\Domain\Charge\Enum\ChargeListSortByEnum;
use App\Domain\Service\DoctrineUuidNormalizer;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TripStatus;
use App\Repository\EntityDoctrineMutator;

class CheckoutChargeDoctrineMutator extends EntityDoctrineMutator
{
    private const string PAYMENT_ALIAS = 'cp';
    private const string CHECKOUT_ALIAS = 'co';

    /**
     * @param int|array<int> $ids
     */
    public function withIds(int|array $ids): static
    {
        if (!\is_array($ids)) {
            $ids = [$ids];
        }

        $this->qb->andWhere($this->rootAlias . '.id IN (:ids)')
            ->setParameter('ids', $ids);

        return $this;
    }

    public function withIdGreaterOrEqualThan(int $startId): static
    {
        $this->qb->andWhere(\sprintf('%s.id >= :startId', $this->rootAlias))
            ->setParameter('startId', $startId);

        return $this;
    }

    public function withProviderTransactionId(string $externalId): static
    {
        $this->qb->andWhere(\sprintf('%s.providerTransactionId = :providerTransactionId', $this->rootAlias))
            ->setParameter('providerTransactionId', $externalId);

        return $this;
    }

    public function withProvider(Provider $provider): static
    {
        $this->qb->andWhere(\sprintf('%s.provider = :provider', $this->rootAlias))
            ->setParameter('provider', $provider);

        return $this;
    }

    public function exceptProvider(Provider $provider): static
    {
        $this->qb->andWhere(\sprintf('%s.provider != :exceptProvider', $this->rootAlias))
            ->setParameter('exceptProvider', $provider);

        return $this;
    }

    /**
     * @param CheckoutChargeType|array<CheckoutChargeType|string> $types
     */
    public function withTypes(CheckoutChargeType|array $types): static
    {
        if (!\is_array($types)) {
            $types = [$types];
        }

        $this->qb->andWhere(\sprintf('%s.type IN (:types)', $this->rootAlias))
            ->setParameter('types', $types);

        return $this;
    }

    /**
     * @param TripStatus|array<TripStatus|string> $statuses
     */
    public function withTripStatuses(TripStatus|array $statuses): static
    {
        if (!\is_array($statuses)) {
            $statuses = [$statuses];
        }

        $this->joinCheckout();

        $this->qb->andWhere(self::CHECKOUT_ALIAS . '.tripStatus IN (:tripStatuses)')
            ->setParameter('tripStatuses', $statuses);

        return $this;
    }

    /**
     * @param CheckoutChargeStatus|array<CheckoutChargeStatus|string> $statutes
     */
    public function withStatuses(CheckoutChargeStatus|array $statutes): static
    {
        if (!\is_array($statutes)) {
            $statutes = [$statutes];
        }
        $this->qb->andWhere(\sprintf('%s.status IN (:statuses)', $this->rootAlias))
            ->setParameter('statuses', $statutes);

        return $this;
    }

    public function authorizedLessThan(\DateTimeInterface $authorizedAtTo): static
    {
        $this->qb->andWhere(\sprintf('%s.authorizedAt <= :authorizedAtTo', $this->rootAlias))
            ->setParameter('authorizedAtTo', $authorizedAtTo);

        return $this;
    }

    public function authorizedGreaterThan(\DateTimeInterface $authorizedAtFrom): static
    {
        $this->qb->andWhere(\sprintf('%s.authorizedAt >= :authorizedAtFrom', $this->rootAlias))
            ->setParameter('authorizedAtFrom', $authorizedAtFrom);

        return $this;
    }

    public function capturedLessThan(\DateTimeInterface $capturedAtTo): static
    {
        $this->qb->andWhere(\sprintf('%s.capturedAt <= :capturedAtTo', $this->rootAlias))
            ->setParameter('capturedAtTo', $capturedAtTo);

        return $this;
    }

    public function updatedLessThan(\DateTimeInterface $updatedAt): static
    {
        $this->qb->andWhere(
            \sprintf('(%s.updatedAt IS NULL OR %s.updatedAt <= :updatedLessThan)', $this->rootAlias, $this->rootAlias)
        )
            ->setParameter('updatedLessThan', $updatedAt);

        return $this;
    }

    public function updatedMoreThan(\DateTimeInterface $updatedAt): static
    {
        $this->qb->andWhere($this->rootAlias . '.updatedAt >= :updatedMoreThan')
            ->setParameter('updatedMoreThan', $updatedAt);

        return $this;
    }

    public function createdLessThan(\DateTimeInterface $createdAt): static
    {
        $this->qb->andWhere(\sprintf('%s.createdAt <= :createdLessThan', $this->rootAlias))
            ->setParameter('createdLessThan', $createdAt);

        return $this;
    }

    public function createdMoreThan(\DateTimeInterface $createdAt): static
    {
        $this->qb->andWhere(\sprintf('%s.createdAt >= :createdMoreThan', $this->rootAlias))
            ->setParameter('createdMoreThan', $createdAt);

        return $this;
    }

    /**
     * @param PaymentOption|array<PaymentOption|string> $paymentOptions
     */
    public function withPaymentOptions(PaymentOption|array $paymentOptions): static
    {
        if (!\is_array($paymentOptions)) {
            $paymentOptions = [$paymentOptions];
        }

        if ($paymentOptions !== []) {
            $this->joinPayment();
            $this->qb->andWhere(\sprintf('%s.paymentOption IN (:paymentOptions)', self::PAYMENT_ALIAS))
                ->setParameter('paymentOptions', $paymentOptions);
        }

        return $this;
    }

    /**
     * @param array<Provider|string> $providers
     */
    public function withProviders(array $providers): static
    {
        $this->qb->andWhere($this->rootAlias . '.provider IN (:providers)')
            ->setParameter('providers', $providers);

        return $this;
    }

    public function withProviderRefId(string $providerRefId): static
    {
        $this->qb->andWhere($this->rootAlias . '.providerRefId = :providerRefId')
            ->setParameter('providerRefId', $providerRefId);

        return $this;
    }

    /**
     * @param array<Currency|string> $currencies
     */
    public function withCurrencies(array $currencies): static
    {
        $this->joinCheckout();

        $this->qb->andWhere(\sprintf('%s.currency IN (:currencies)', self::CHECKOUT_ALIAS))
            ->setParameter('currencies', $currencies);

        return $this;
    }

    public function withAmountMoreThan(float $amount): static
    {
        $this->qb->andWhere($this->rootAlias . '.amount >= :amountFrom')
            ->setParameter('amountFrom', $amount);

        return $this;
    }

    public function withAmountLessThan(float $amount): static
    {
        $this->qb->andWhere($this->rootAlias . '.amount <= :amountTo')
            ->setParameter('amountTo', $amount);

        return $this;
    }

    public function withCheckoutId(string $checkoutId): static
    {
        $this->joinCheckout();

        $this->qb->andWhere(\sprintf('%s.id IN (:checkoutId)', self::CHECKOUT_ALIAS))
            ->setParameter('checkoutId', DoctrineUuidNormalizer::normalize($checkoutId));

        return $this;
    }

    public function withTripId(string $tripId): static
    {
        $this->joinCheckout();

        $this->qb->andWhere(\sprintf('%s.refId IN (:tripId)', self::CHECKOUT_ALIAS))
            ->setParameter('tripId', $tripId);

        return $this;
    }

    public function withTotals(): static
    {
        $this->joinCheckout();

        $this->qb
            ->select(
                $this->alias('status'),
                $this->alias('currency', self::CHECKOUT_ALIAS),
                \sprintf('COUNT(%s.id) AS totalCount', $this->rootAlias),
                \sprintf('SUM(%s.amount) AS totalAmount', $this->rootAlias),
            )
            ->groupBy(
                $this->alias('status'),
                $this->alias('currency', self::CHECKOUT_ALIAS)
            );

        return $this;
    }

    public function orderBy(string $sortField, bool $desc = false): static
    {
        $direction = $desc ? self::DESC : self::ASC;

        switch (ChargeListSortByEnum::from($sortField)) {
            case ChargeListSortByEnum::CREATED_AT:
                $this->qb->orderBy($this->alias('createdAt'), $direction);
                break;
            case ChargeListSortByEnum::CHARGE_ID:
            case ChargeListSortByEnum::ID:
                $this->qb->orderBy($this->alias('id'), $direction);
                break;
            case ChargeListSortByEnum::STATUS:
                $this->qb->orderBy($this->alias('status'), $direction);
                break;
            case ChargeListSortByEnum::AMOUNT:
                $this->qb->orderBy($this->alias('amount'), $direction);
                break;
            case ChargeListSortByEnum::TYPE:
                $this->qb->orderBy($this->alias('type'), $direction);
                break;
            case ChargeListSortByEnum::PROVIDER:
                $this->qb->orderBy($this->alias('provider'), $direction);
                break;
            case ChargeListSortByEnum::PROVIDER_REF_ID:
                $this->qb->orderBy($this->alias('providerRefId'), $direction);
                break;
            case ChargeListSortByEnum::MERCHANT_ID:
                $this->qb->orderBy($this->alias('providerTransactionId'), $direction);
                break;
            case ChargeListSortByEnum::TRIP_ID:
                $this->joinCheckout();
                $this->qb->orderBy($this->alias('refId', self::CHECKOUT_ALIAS), $direction);
                break;
        }

        return $this;
    }

    private function joinPayment(): void
    {
        if (!\in_array(self::PAYMENT_ALIAS, $this->qb->getAllAliases(), true)) {
            $this->qb->innerJoin(
                $this->alias('checkoutPayment'),
                self::PAYMENT_ALIAS,
            );
        }
    }

    private function joinCheckout(): void
    {
        $this->joinPayment();

        if (!\in_array(self::CHECKOUT_ALIAS, $this->qb->getAllAliases(), true)) {
            $this->qb->innerJoin(
                $this->alias('checkout', self::PAYMENT_ALIAS),
                self::CHECKOUT_ALIAS,
            );
        }
    }
}
