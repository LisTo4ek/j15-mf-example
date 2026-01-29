<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Mapping\Dto\Configurator\ChargeSortingDtoConfigurator;
use App\Api\Request\Resource\ApiChargeSorting;
use App\Domain\Charge\Dto\SortingDto;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

class ChargeSortingDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiChargeSorting($config);
    }

    private function fromApiChargeSorting(AutoMapperConfigInterface $config): void
    {
        ChargeSortingDtoConfigurator::create(
            $config->registerMapping(
                ApiChargeSorting::class,
                SortingDto::class,
            )
        )
            ->configureSortBy()
            ->configureSortDir();
    }
}
