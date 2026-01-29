<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto\Configurator;

use App\Api\Request\Resource\ApiChargeSorting;
use App\Domain\Charge\Enum\ChargeListSortByEnum;
use AutoMapperPlus\Configuration\MappingInterface;

final readonly class ChargeSortingDtoConfigurator
{
    private function __construct(
        protected MappingInterface $mapping,
    ) {
    }

    public static function create(MappingInterface $mapping): self
    {
        return new self($mapping);
    }

    public function configureSortBy(): self
    {
        $this->mapping->forMember(
            'sortBy',
            static function (ApiChargeSorting $apiFilter): ChargeListSortByEnum {
                return $apiFilter->getSortBy()
                    ? ChargeListSortByEnum::from($apiFilter->getSortBy())
                    : ChargeListSortByEnum::CREATED_AT;
            }
        );

        return $this;
    }

    public function configureSortDir(): self
    {
        $this->mapping->forMember(
            'sortDir',
            static function (ApiChargeSorting $apiFilter): bool {
                return ($apiFilter->getSortDir() ?? 1) !== 0;
            }
        );

        return $this;
    }
}
