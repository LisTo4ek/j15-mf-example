<?php

declare(strict_types=1);

namespace App\Repository\Refund\Query;

use App\Domain\Service\DoctrineUuidNormalizer;
use App\Entity\Checkout;
use App\Entity\Customer;
use App\Entity\Enum\RefundStatus;
use App\Repository\EntityDoctrineMutator;
use Doctrine\ORM\Query\Expr\Join;
use Symfony\Component\Uid\Uuid;

class RefundDoctrineMutator extends EntityDoctrineMutator
{
    private const CHECKOUT_ALIAS = 'ch';
    private const CUSTOMER_ALIAS = 'ca';

    /**
     * @param Uuid|string|array<Uuid|string> $ids
     */
    public function withIds(Uuid|string|array $ids): static
    {
        if (!\is_array($ids)) {
            $ids = [$ids];
        }

        $ids = DoctrineUuidNormalizer::normalize($ids);
        $this->qb->andWhere(\sprintf('%s.id IN (:ids)', $this->rootAlias))
            ->setParameter('ids', $ids);

        return $this;
    }

    /**
     * @param RefundStatus|array<RefundStatus|string> $statutes
     */
    public function withStatuses(RefundStatus|array $statutes): static
    {
        if (!\is_array($statutes)) {
            $statutes = [$statutes];
        }
        $this->qb->andWhere(\sprintf('%s.status IN (:statuses)', $this->rootAlias))
            ->setParameter('statuses', $statutes);

        return $this;
    }

    public function withExternalId(string $externalId): static
    {
        $this->joinCheckout();

        $this->qb->andWhere(\sprintf('%s.refId = :refId', self::CHECKOUT_ALIAS))
            ->setParameter('refId', $externalId);

        return $this;
    }

    public function withCustomerId(string $customerId): static
    {
        $this->joinCustomer();

        $this->qb->andWhere(\sprintf('%s.externalId = :externalId', self::CUSTOMER_ALIAS))
            ->setParameter('externalId', $customerId);

        return $this;
    }

    public function createdMoreThan(\DateTimeInterface $createdAt): static
    {
        $this->qb->andWhere(\sprintf('%s.createdAt > :createdAt', $this->rootAlias))
            ->setParameter('createdAt', $createdAt);

        return $this;
    }

    public function createdLessThan(\DateTimeInterface $createdAt): static
    {
        $this->qb->andWhere(\sprintf('%s.createdAt < :createdAt', $this->rootAlias))
            ->setParameter('createdAt', $createdAt);

        return $this;
    }

    private function joinCheckout(): void
    {
        if (!\in_array(self::CHECKOUT_ALIAS, $this->qb->getAllAliases(), true)) {
            $this->qb->join(
                Checkout::class,
                self::CHECKOUT_ALIAS,
                Join::WITH,
                \sprintf('%s.checkout = %s', $this->rootAlias, self::CHECKOUT_ALIAS)
            );
        }
    }

    private function joinCustomer(): void
    {
        $this->joinCheckout();

        if (!\in_array(self::CUSTOMER_ALIAS, $this->qb->getAllAliases(), true)) {
            $this->qb->join(
                Customer::class,
                self::CUSTOMER_ALIAS,
                Join::WITH,
                \sprintf('%s.customer = %s', self::CHECKOUT_ALIAS, self::CUSTOMER_ALIAS)
            );
        }
    }
}
