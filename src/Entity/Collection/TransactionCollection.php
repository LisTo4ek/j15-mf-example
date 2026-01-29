<?php

declare(strict_types=1);

namespace App\Entity\Collection;

use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * @template-extends ArrayCollection<int, Transaction>
 */
class TransactionCollection extends ArrayCollection
{
    /**
     * {@inheritDoc}
     *
     * @psalm-param Closure(Transaction, int):bool $p
     *
     * @return TransactionCollection
     *
     * @psalm-return TransactionCollection
     */
    public function filter(\Closure $p): self
    {
        // @phpstan-ignore-next-line
        return parent::filter($p);
    }

    public function withType(?TransactionType $type): self
    {
        return $type
            ? $this->filter(static fn(Transaction $transaction) => $transaction->getType() === $type)
            : $this;
    }

    public function withStatus(?TransactionStatus $status): self
    {
        return $status
            ? $this->filter(static fn(Transaction $transaction) => $transaction->getStatus() === $status)
            : $this;
    }

    public function withRefId(?string $refId): self
    {
        return $refId
            ? $this->filter(static fn(Transaction $transaction) => $transaction->getProviderRefId() === $refId)
            : $this;
    }

    public function withDeclineReason(): self
    {
        return $this->filter(static fn(Transaction $transaction) => $transaction->getDeclineReason() !== null);
    }

    // @phpstan-ignore-next-line
    public function first(): ?Transaction
    {
        return parent::first() ?: null;
    }

    // @phpstan-ignore-next-line
    public function last(): ?Transaction
    {
        return parent::last() ?: null;
    }

    public function getAmount(): float
    {
        return $this->reduce(
            static fn(float $carry, Transaction $transaction) => $carry + $transaction->getAmount(),
            0.0
        );
    }
}
