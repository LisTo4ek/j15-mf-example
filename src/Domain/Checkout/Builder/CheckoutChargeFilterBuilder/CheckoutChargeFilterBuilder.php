<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder;

use App\Domain\Charge\Enum\ChargeListSortByEnum;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;

class CheckoutChargeFilterBuilder extends AbstractCheckoutChargeFilterBuilder
{
    public function applyCreatedFromFilter(?\DateTimeInterface $dateFrom): self
    {
        if ($dateFrom) {
            $this->mutator = $this->mutator->createdMoreThan($dateFrom);
        }

        return $this;
    }

    public function applyCreatedToFilter(?\DateTimeInterface $dateTo): self
    {
        if ($dateTo) {
            $this->mutator = $this->mutator->createdLessThan($dateTo);
        }

        return $this;
    }

    public function applyUpdatedFromFilter(?\DateTimeInterface $dateFrom): self
    {
        if ($dateFrom) {
            $this->mutator = $this->mutator->updatedMoreThan($dateFrom);
        }

        return $this;
    }

    public function applyUpdatedToFilter(?\DateTimeInterface $dateTo): self
    {
        if ($dateTo) {
            $this->mutator = $this->mutator->updatedLessThan($dateTo);
        }

        return $this;
    }

    /**
     * @param array<int>|null $ids
     */
    public function applyIdsFilter(?array $ids): self
    {
        if ($ids) {
            $this->mutator = $this->mutator->withIds($ids);
        }

        return $this;
    }

    /**
     * @param array<string|CheckoutChargeStatus>|null $statuses
     */
    public function applyStatusesFilter(?array $statuses): self
    {
        if ($statuses) {
            $this->mutator = $this->mutator->withStatuses($statuses);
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

    public function applyProviderRefIdFilter(?string $providerRefId): self
    {
        if ($providerRefId) {
            $this->mutator = $this->mutator->withProviderRefId($providerRefId);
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

    /**
     * @param array<string|Currency>|null $currencies
     */
    public function applyCurrenciesFilter(?array $currencies): self
    {
        if ($currencies) {
            $this->mutator = $this->mutator->withCurrencies($currencies);
        }

        return $this;
    }

    /**
     * @param array<string|CheckoutChargeType>|null $types
     */
    public function applyChargeTypesFilter(?array $types): self
    {
        if ($types) {
            $this->mutator = $this->mutator->withTypes($types);
        }

        return $this;
    }

    public function applyAmountMoreThanFilter(?float $amount): self
    {
        if ($amount) {
            $this->mutator = $this->mutator->withAmountMoreThan($amount);
        }

        return $this;
    }

    public function applyAmountLessThanFilter(?float $amount): self
    {
        if ($amount) {
            $this->mutator = $this->mutator->withAmountLessThan($amount);
        }

        return $this;
    }

    public function applyCheckoutIdFilter(?string $checkoutId): self
    {
        if ($checkoutId) {
            $this->mutator = $this->mutator->withCheckoutId($checkoutId);
        }

        return $this;
    }

    public function applyMerchantIdFilter(?string $merchantId): self
    {
        if ($merchantId) {
            $this->mutator = $this->mutator->withProviderTransactionId($merchantId);
        }

        return $this;
    }

    public function applyTripIdFilter(?string $tripId): self
    {
        if ($tripId) {
            $this->mutator = $this->mutator->withTripId($tripId);
        }

        return $this;
    }

    public function applySortBy(ChargeListSortByEnum $sortBy, bool $sortDir): self
    {
        $this->mutator = $this->mutator->orderBy($sortBy->value, $sortDir);

        return $this;
    }

    public function withTotals(): self
    {
        $this->mutator->withTotals();

        return $this;
    }

    public static function buildDefaultFilter(
        CheckoutChargeDoctrineMutator $mutator,
        CheckoutChargeFilterableInterface $data,
    ): self {
        return self::create($mutator)
            ->applyIdsFilter($data->getChargeId() ? [$data->getChargeId()] : null)
            ->applyCheckoutIdFilter($data->getCheckoutId())
            ->applyMerchantIdFilter($data->getMerchantId())
            ->applyTripIdFilter($data->getTripId())
            ->applyProviderRefIdFilter($data->getProviderRefId())
            ->applyCreatedFromFilter($data->getCreatedFrom())
            ->applyCreatedToFilter($data->getCreatedTo())
            ->applyUpdatedFromFilter($data->getUpdatedFrom())
            ->applyUpdatedToFilter($data->getUpdatedTo())
            ->applyChargeTypesFilter($data->getChargeTypes())
            ->applyStatusesFilter($data->getChargeStatuses())
            ->applyProvidersFilter($data->getProviders())
            ->applyPaymentOptionsFilter($data->getPaymentOptions())
            ->applyCurrenciesFilter($data->getCurrencies())
            ->applyAmountMoreThanFilter($data->getAmountFrom())
            ->applyAmountLessThanFilter($data->getAmountTo());
    }
}
