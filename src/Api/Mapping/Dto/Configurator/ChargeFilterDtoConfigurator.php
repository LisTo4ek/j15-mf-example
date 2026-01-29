<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto\Configurator;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Request\Resource\ApiChargeFilter;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use AutoMapperPlus\Configuration\MappingInterface;

final readonly class ChargeFilterDtoConfigurator
{
    private function __construct(
        protected MappingInterface $mapping,
    ) {
    }

    public static function create(MappingInterface $mapping): self
    {
        return new self($mapping);
    }

    public function configureChargeTypes(): self
    {
        $this->mapping->forMember(
            'chargeTypes',
            static function (ApiChargeFilter $apiFilter): ?array {
                return \array_map(
                    static fn(string $value): CheckoutChargeType => CheckoutChargeType::from($value),
                    $apiFilter->getChargeTypes() ?? []
                ) ?: null;
            }
        );

        return $this;
    }

    public function configureChargeStatuses(): self
    {
        $this->mapping->forMember(
            'statuses',
            static function (ApiChargeFilter $apiFilter): ?array {
                return \array_map(
                    static fn(string $value): CheckoutChargeStatus => CheckoutChargeStatus::from($value),
                    $apiFilter->getChargeStatuses() ?? []
                ) ?: null;
            }
        );

        return $this;
    }

    public function configureProviders(): self
    {
        $this->mapping->forMember(
            'providers',
            static function (ApiChargeFilter $apiFilter): ?array {
                return \array_map(
                    static fn(string $value): Provider => Provider::from($value),
                    $apiFilter->getProviders() ?? []
                ) ?: null;
            }
        );

        return $this;
    }

    public function configurePaymentOptions(): self
    {
        $this->mapping->forMember(
            'paymentOptions',
            static function (ApiChargeFilter $apiFilter): ?array {
                return \array_map(
                    static fn(string $value): PaymentOption => PaymentOption::from($value),
                    $apiFilter->getPaymentOptions() ?? []
                ) ?: null;
            }
        );

        return $this;
    }

    public function configureCurrencies(): self
    {
        $this->mapping->forMember(
            'currencies',
            static function (ApiChargeFilter $apiFilter): ?array {
                return \array_map(
                    static fn(string $value): Currency => Currency::from($value),
                    $apiFilter->getCurrencies() ?? []
                ) ?: null;
            }
        );

        return $this;
    }

    public function configureCreatedFrom(): self
    {
        $this->mapping->forMember(
            'createdFrom',
            static fn(ApiChargeFilter $apiFilter): ?\DateTimeImmutable => $apiFilter->getCreatedFrom()
                ? new \DateTimeImmutable($apiFilter->getCreatedFrom())
                : null
        );

        return $this;
    }

    public function configureCreatedTo(): self
    {
        $this->mapping->forMember(
            'createdTo',
            static fn(ApiChargeFilter $apiFilter): ?\DateTimeImmutable => $apiFilter->getCreatedTo()
                ? new \DateTimeImmutable($apiFilter->getCreatedTo())
                : null
        );

        return $this;
    }

    public function configureUpdatedFrom(): self
    {
        $this->mapping->forMember(
            'updatedFrom',
            static fn(ApiChargeFilter $apiFilter): ?\DateTimeImmutable => $apiFilter->getUpdatedFrom()
                ? new \DateTimeImmutable($apiFilter->getUpdatedFrom())
                : null
        );

        return $this;
    }

    public function configureUpdatedTo(): self
    {
        $this->mapping->forMember(
            'updatedTo',
            static fn(ApiChargeFilter $apiFilter): ?\DateTimeImmutable => $apiFilter->getUpdatedTo()
                ? new \DateTimeImmutable($apiFilter->getUpdatedTo())
                : null
        );

        return $this;
    }

    public function configureAmountFrom(): self
    {
        $this->mapping->forMember(
            'amountFrom',
            static fn(ApiChargeFilter $apiFilter): ?float => $apiFilter->getAmountFrom()
                ? ApiMoneyMapper::fromApiMoney($apiFilter->getAmountFrom())
                : null,
        );

        return $this;
    }

    public function configureAmountTo(): self
    {
        $this->mapping->forMember(
            'amountTo',
            static fn(ApiChargeFilter $apiFilter): ?float => $apiFilter->getAmountTo()
                ? ApiMoneyMapper::fromApiMoney($apiFilter->getAmountTo())
                : null,
        );

        return $this;
    }
}
