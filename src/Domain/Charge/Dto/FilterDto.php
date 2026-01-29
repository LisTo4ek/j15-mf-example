<?php

declare(strict_types=1);

namespace App\Domain\Charge\Dto;

use App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder\CheckoutChargeFilterable;
use App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder\CheckoutChargeFilterableInterface;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;

final readonly class FilterDto implements CheckoutChargeFilterableInterface
{
    use CheckoutChargeFilterable;

    /**
     * @param array<CheckoutChargeType>|null $chargeTypes
     * @param array<CheckoutChargeStatus>|null $chargeStatuses
     * @param array<Provider>|null $providers
     * @param array<PaymentOption>|null $paymentOptions
     * @param array<Currency>|null $currencies
     */
    public function __construct(
        public ?int $chargeId,
        public ?string $checkoutId,
        public ?string $merchantId,
        public ?string $tripId,
        public ?string $providerRefId,
        public ?\DateTimeImmutable $createdFrom,
        public ?\DateTimeImmutable $createdTo,
        public ?\DateTimeImmutable $updatedFrom,
        public ?\DateTimeImmutable $updatedTo,
        public ?array $chargeTypes,
        public ?array $chargeStatuses,
        public ?array $providers,
        public ?array $paymentOptions,
        public ?array $currencies,
        public ?float $amountFrom,
        public ?float $amountTo,
    ) {
    }
}
