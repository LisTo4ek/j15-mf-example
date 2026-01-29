<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder;

use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;

trait CheckoutChargeFilterable
{
    public function getChargeId(): ?int
    {
        return $this->chargeId;
    }

    public function getCheckoutId(): ?string
    {
        return $this->checkoutId;
    }

    public function getMerchantId(): ?string
    {
        return $this->merchantId;
    }

    public function getTripId(): ?string
    {
        return $this->tripId;
    }

    public function getProviderRefId(): ?string
    {
        return $this->providerRefId;
    }

    /**
     * @return array<CheckoutChargeStatus>|null
     */
    public function getChargeStatuses(): ?array
    {
        return $this->chargeStatuses;
    }

    /**
     * @return array<Provider>|null
     */
    public function getProviders(): ?array
    {
        return $this->providers;
    }

    /**
     * @return array<PaymentOption>|null
     */
    public function getPaymentOptions(): ?array
    {
        return $this->paymentOptions;
    }

    /**
     * @return array<Currency>|null
     */
    public function getCurrencies(): ?array
    {
        return $this->currencies;
    }

    /**
     * @return array<CheckoutChargeType>|null
     */
    public function getChargeTypes(): ?array
    {
        return $this->chargeTypes;
    }

    public function getCreatedFrom(): ?\DateTimeInterface
    {
        return $this->createdFrom;
    }

    public function getCreatedTo(): ?\DateTimeInterface
    {
        return $this->createdTo;
    }

    public function getUpdatedFrom(): ?\DateTimeInterface
    {
        return $this->updatedFrom;
    }

    public function getUpdatedTo(): ?\DateTimeInterface
    {
        return $this->updatedTo;
    }

    public function getAmountFrom(): ?float
    {
        return $this->amountFrom;
    }

    public function getAmountTo(): ?float
    {
        return $this->amountTo;
    }
}
