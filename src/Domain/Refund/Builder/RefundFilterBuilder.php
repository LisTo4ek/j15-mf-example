<?php

declare(strict_types=1);

namespace App\Domain\Refund\Builder;

use App\Entity\Enum\RefundStatus;
use App\Repository\Refund\Query\RefundDoctrineMutator;
use Symfony\Component\Uid\Uuid;

class RefundFilterBuilder
{
    final private function __construct(
        private RefundDoctrineMutator $mutator,
    ) {
    }

    public static function create(RefundDoctrineMutator $mutator): self
    {
        return new static($mutator);
    }

    /**
     * @param array<string|Uuid>|null $ids
     */
    public function applyIdsFilter(?array $ids): self
    {
        if (!empty($ids)) {
            $this->mutator = $this->mutator->withIds($ids);
        }

        return $this;
    }

    /**
     * @param array<string|RefundStatus>|null $statuses
     */
    public function applyStatusesFilter(?array $statuses): self
    {
        if (!empty($statuses)) {
            $this->mutator = $this->mutator->withStatuses($statuses);
        }

        return $this;
    }

    public function applyDateFromFilter(?\DateTimeInterface $dateFrom): self
    {
        if (!empty($dateFrom)) {
            $this->mutator = $this->mutator->createdMoreThan($dateFrom);
        }

        return $this;
    }

    public function applyDateToFilter(?\DateTimeInterface $dateTo): self
    {
        if (!empty($dateTo)) {
            $this->mutator = $this->mutator->createdLessThan($dateTo);
        }

        return $this;
    }

    public function applyExternalIdFilter(?string $externalId): self
    {
        if (!empty($externalId)) {
            $this->mutator = $this->mutator->withExternalId($externalId);
        }

        return $this;
    }

    public function applyCustomerIdFilter(?string $customerId): self
    {
        if (!empty($customerId)) {
            $this->mutator = $this->mutator->withCustomerId($customerId);
        }

        return $this;
    }

    public function applySortBy(string $sortBy = 'createdAt', bool $sortDir = true): self
    {
        $this->mutator = $this->mutator->orderBy($sortBy, $sortDir);

        return $this;
    }

    public function getResult(): RefundDoctrineMutator
    {
        return $this->mutator;
    }
}
