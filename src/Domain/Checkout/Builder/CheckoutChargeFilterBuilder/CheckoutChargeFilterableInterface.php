<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder;

use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;

interface CheckoutChargeFilterableInterface
{
    public function getChargeId(): ?int;

    public function getCheckoutId(): ?string;

    public function getMerchantId(): ?string;

    public function getTripId(): ?string;

    public function getProviderRefId(): ?string;

    public function getCreatedFrom(): ?\DateTimeInterface;

    public function getCreatedTo(): ?\DateTimeInterface;

    public function getUpdatedFrom(): ?\DateTimeInterface;

    public function getUpdatedTo(): ?\DateTimeInterface;

    /**
     * @return array<CheckoutChargeType>|null
     */
    public function getChargeTypes(): ?array;

    /**
     * @return array<CheckoutChargeStatus>|null
     */
    public function getChargeStatuses(): ?array;

    /**
     * @return array<Provider>|null
     */
    public function getProviders(): ?array;

    /**
     * @return array<PaymentOption>|null
     */
    public function getPaymentOptions(): ?array;

    /**
     * @return array<Currency>|null
     */
    public function getCurrencies(): ?array;

    public function getAmountFrom(): ?float;

    public function getAmountTo(): ?float;
}
