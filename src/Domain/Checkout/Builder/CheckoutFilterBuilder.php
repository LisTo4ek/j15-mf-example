<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Repository\Checkout\Query\CheckoutDoctrineMutator;
use Symfony\Component\Uid\Uuid;

class CheckoutFilterBuilder
{
    final private function __construct(
        private CheckoutDoctrineMutator $mutator,
    ) {
    }

    public static function create(CheckoutDoctrineMutator $mutator): self
    {
        return new static($mutator);
    }

    /**
     * @param array<string|Uuid>|null $ids
     */
    public function applyIdsFilter(?array $ids): self
    {
        if ($ids) {
            $this->mutator = $this->mutator->withIds($ids);
        }

        return $this;
    }

    /**
     * @param array<string|CheckoutStatus>|null $statuses
     */
    public function applyStatusesFilter(?array $statuses): self
    {
        if ($statuses) {
            $this->mutator = $this->mutator->withStatuses($statuses);
        }

        return $this;
    }

    public function applyDateFromFilter(?\DateTimeInterface $dateFrom): self
    {
        if ($dateFrom) {
            $this->mutator = $this->mutator->createdMoreThan($dateFrom);
        }

        return $this;
    }

    public function applyDateToFilter(?\DateTimeInterface $dateTo): self
    {
        if ($dateTo) {
            $this->mutator = $this->mutator->createdLessThan($dateTo);
        }

        return $this;
    }

    public function applyExternalIdFilter(?string $externalId): self
    {
        if ($externalId) {
            $this->mutator = $this->mutator->withReferenceId($externalId);
        }

        return $this;
    }

    public function applyCustomerIdFilter(?string $customerId): self
    {
        if ($customerId) {
            $this->mutator = $this->mutator->withCustomerId($customerId);
        }

        return $this;
    }

    /**
     * @param array<string|Provider>|null $providers
     */
    public function applyProvidersFilter(?array $providers): self
    {
        if ($providers) {
            $this->mutator = $this->mutator->withProviders($providers);
        }

        return $this;
    }

    public function applyCurrencyFilter(string|Currency|null $currency): self
    {
        if ($currency) {
            $this->mutator = $this->mutator->withCurrency($currency);
        }

        return $this;
    }

    /**
     * @param array<string|PaymentOption>|null $paymentOptions
     */
    public function applyPaymentOptionsFilter(?array $paymentOptions): self
    {
        if ($paymentOptions) {
            $this->mutator = $this->mutator->withPaymentOptions($paymentOptions);
        }

        return $this;
    }

    public function applyFlowTypeFilter(string|CheckoutFlowType|null $flowType): self
    {
        if ($flowType) {
            $this->mutator = $this->mutator->withFlowType($flowType);
        }

        return $this;
    }

    public function applySearchFilter(?string $search): self
    {
        if ($search) {
            $this->mutator = $this->mutator->withSearch($search);
        }

        return $this;
    }

    public function applySortBy(string $sortBy = 'createdAt', bool $sortDir = true): self
    {
        $this->mutator = $this->mutator->orderBy($sortBy, $sortDir);

        return $this;
    }

    public function getResult(): CheckoutDoctrineMutator
    {
        return $this->mutator;
    }
}
