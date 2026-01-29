<?php

declare(strict_types=1);

namespace App\Repository\Checkout\Query;

use App\Domain\Service\DoctrineUuidNormalizer;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TripStatus;
use App\Repository\EntityDoctrineMutator;
use Symfony\Component\Uid\Uuid;

class CheckoutDoctrineMutator extends EntityDoctrineMutator
{
    private const string CUSTOMER_ALIAS = 'cu';
    private const string CHARGE_ALIAS = 'ch';
    private const string PAYMENT_ALIAS = 'cp';
    private const string TRANSACTION_ALIAS = 'tr';

    /**
     * @param Uuid|string|array<Uuid|string> $ids
     */
    public function withIds(Uuid|string|array $ids): static
    {
        if (!\is_array($ids)) {
            $ids = [$ids];
        }

        $ids = DoctrineUuidNormalizer::normalize($ids);
        $this->qb->andWhere($this->rootAlias . '.id IN (:ids)')
            ->setParameter('ids', $ids);

        return $this;
    }

    /**
     * @param CheckoutStatus|array<CheckoutStatus|string> $statutes
     */
    public function withStatuses(CheckoutStatus|array $statutes): static
    {
        if (!\is_array($statutes)) {
            $statutes = [$statutes];
        }
        $this->qb->andWhere($this->rootAlias . '.status IN (:statuses)')
            ->setParameter('statuses', $statutes);

        return $this;
    }

    public function withTripStatusesSuitableForUpdate(): static
    {
        $this->qb->andWhere(
            $this->rootAlias . '.tripStatus IN (:tripStatuses) OR ' . $this->rootAlias . '.tripStatus IS NULL'
        )
            ->setParameter('tripStatuses', TripStatus::NOT_FINAL_STATUSES);

        return $this;
    }

    /**
     * @param CheckoutChargeStatus|array<CheckoutChargeStatus|string> $statutes
     */
    public function withChargeStatuses(CheckoutChargeStatus|array $statutes): static
    {
        if (!\is_array($statutes)) {
            $statutes = [$statutes];
        }

        $this->joinCharges();

        $this->qb->andWhere(self::CHARGE_ALIAS . '.status IN (:chargeStatuses)')
            ->setParameter('chargeStatuses', $statutes);

        return $this;
    }

    /**
     * @param CheckoutChargeType|array<CheckoutChargeType|string> $types
     */
    public function withChargeTypes(CheckoutChargeType|array $types): static
    {
        if (!\is_array($types)) {
            $types = [$types];
        }

        $this->joinCharges();

        $this->qb->andWhere(self::CHARGE_ALIAS . '.type IN (:chargeTypes)')
            ->setParameter('chargeTypes', $types);

        return $this;
    }

    public function withChargeAuthorizedBetween(
        \DateTimeInterface $authorizedAtFrom,
        \DateTimeInterface $authorizedAtTo,
    ): static {
        $this->joinCharges();

        $this->qb->andWhere(self::CHARGE_ALIAS . '.authorizedAt >= :chargeAuthorizedAtFrom')
            ->setParameter('chargeAuthorizedAtFrom', $authorizedAtFrom);
        $this->qb->andWhere(self::CHARGE_ALIAS . '.authorizedAt <= :chargeAuthorizedAtTo')
            ->setParameter('chargeAuthorizedAtTo', $authorizedAtTo);

        return $this;
    }

    public function withReferenceId(string $externalId): static
    {
        $this->qb->andWhere($this->rootAlias . '.refId = :refId')
            ->setParameter('refId', $externalId);

        return $this;
    }

    public function withCustomerId(string $customerId): static
    {
        $this->joinCustomer();

        $this->qb->andWhere(self::CUSTOMER_ALIAS . '.externalId = :externalId')
            ->setParameter('externalId', $customerId);

        return $this;
    }

    public function createdMoreThan(\DateTimeInterface $createdAt): static
    {
        $this->qb->andWhere($this->rootAlias . '.createdAt > :createdMoreThan')
            ->setParameter('createdMoreThan', $createdAt);

        return $this;
    }

    public function createdLessThan(\DateTimeInterface $createdAt): static
    {
        $this->qb->andWhere($this->rootAlias . '.createdAt < :createdLessThan')
            ->setParameter('createdLessThan', $createdAt);

        return $this;
    }

    public function updatedLessThan(\DateTimeInterface $updatedAt): static
    {
        $this->qb->andWhere($this->rootAlias . '.updatedAt < :updatedLessThan')
            ->setParameter('updatedLessThan', $updatedAt);

        return $this;
    }

    /**
     * @param array<Provider|string> $providers
     */
    public function withProviders(array $providers): static
    {
        $this->joinCharges();

        $this->qb->andWhere(self::CHARGE_ALIAS . '.provider IN (:providers)')
            ->setParameter('providers', $providers);

        return $this;
    }

    public function withCurrency(string|Currency $currency): static
    {
        $this->qb->andWhere($this->rootAlias . '.currency = :currency')
            ->setParameter('currency', $currency);

        return $this;
    }

    /**
     * @param array<PaymentOption|string> $paymentOptions
     */
    public function withPaymentOptions(array $paymentOptions): static
    {
        $this->joinPayments();

        $this->qb->andWhere(self::PAYMENT_ALIAS . '.paymentOption IN (:paymentOptions)')
            ->setParameter('paymentOptions', $paymentOptions);

        return $this;
    }

    public function withFlowType(string|CheckoutFlowType $flowType): static
    {
        $this->qb->andWhere($this->rootAlias . '.flowType = :flowType')
            ->setParameter('flowType', $flowType);

        return $this;
    }

    public function withSearch(string $search): static
    {
        $this->joinTransactions();

        $this->qb
            ->andWhere(
                $this->qb->expr()->orX(
                    $this->qb->expr()->eq(
                        $this->rootAlias . '.id',
                        ':uuid'
                    ),
                    $this->qb->expr()->eq(
                        $this->rootAlias . '.pqId',
                        ':search'
                    ),
                    $this->qb->expr()->eq(
                        $this->rootAlias . '.refId',
                        ':search'
                    ),
                    $this->qb->expr()->eq(
                        self::CHARGE_ALIAS . '.id',
                        ':search'
                    ),
                    $this->qb->expr()->eq(
                        self::TRANSACTION_ALIAS . '.id',
                        ':search'
                    ),
                    $this->qb->expr()->eq(
                        self::TRANSACTION_ALIAS . '.providerRefId',
                        ':search'
                    ),
                    $this->qb->expr()->eq(
                        self::CHARGE_ALIAS . '.providerTransactionId',
                        ':search'
                    ),
                    $this->qb->expr()->eq(
                        self::TRANSACTION_ALIAS . '.providerRefId',
                        ':search'
                    ),
                )
            )
            ->setParameter('search', $search)
            ->setParameter('uuid', DoctrineUuidNormalizer::normalize($search));

        return $this;
    }

    private function joinCustomer(): void
    {
        if (!\in_array(self::CUSTOMER_ALIAS, $this->qb->getAllAliases(), true)) {
            $this->qb->leftJoin(
                $this->alias('customer'),
                self::CUSTOMER_ALIAS,
            );
        }
    }

    private function joinPayments(): void
    {
        if (!\in_array(self::PAYMENT_ALIAS, $this->qb->getAllAliases(), true)) {
            $this->qb->leftJoin(
                $this->alias('payments'),
                self::PAYMENT_ALIAS,
            );
        }
    }

    private function joinCharges(): void
    {
        $this->joinPayments();

        if (!\in_array(self::CHARGE_ALIAS, $this->qb->getAllAliases(), true)) {
            $this->qb->leftJoin(
                $this->alias('charges', self::PAYMENT_ALIAS),
                self::CHARGE_ALIAS,
            );
        }
    }

    private function joinTransactions(): void
    {
        $this->joinCharges();

        if (!\in_array(self::TRANSACTION_ALIAS, $this->qb->getAllAliases(), true)) {
            $this->qb->leftJoin(
                $this->alias('transactions', self::CHARGE_ALIAS),
                self::TRANSACTION_ALIAS,
            );
        }
    }
}
