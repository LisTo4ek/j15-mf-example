<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Mapping\Dto\Configurator\ChargeFilterDtoConfigurator;
use App\Api\Request\Resource\ApiChargeFilter;
use App\Domain\Charge\Dto\FilterDto;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

class ChargeFilterDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiChargeFilter($config);
    }

    private function fromApiChargeFilter(AutoMapperConfigInterface $config): void
    {
        ChargeFilterDtoConfigurator::create(
            $config->registerMapping(
                ApiChargeFilter::class,
                FilterDto::class,
            )
        )
            ->configureCreatedFrom()
            ->configureCreatedTo()
            ->configureUpdatedFrom()
            ->configureUpdatedTo()
            ->configureChargeTypes()
            ->configureChargeStatuses()
            ->configureProviders()
            ->configurePaymentOptions()
            ->configureCurrencies()
            ->configureAmountFrom()
            ->configureAmountTo();
    }
}
