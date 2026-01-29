<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message\Configurator;

use App\Api\Request\ApiListRequest;
use App\Domain\Charge\Dto\FilterDto;
use App\Domain\Charge\Enum\ChargeListSortByEnum;
use AutoMapperPlus\MappingOperation\Operation;

final class ChargeListMessageConfigurator extends ListMessageConfigurator
{
    public function configureFilter(): self
    {
        $this->mapping->forMember(
            'filter',
            Operation::mapTo(FilterDto::class),
        );

        return $this;
    }

    public function configureSortBy(): static
    {
        $this->mapping->forMember(
            'sortBy',
            static function (ApiListRequest $apiRequest): ChargeListSortByEnum {
                return $apiRequest->getSortBy()
                    ? ChargeListSortByEnum::from($apiRequest->getSortBy())
                    : ChargeListSortByEnum::CREATED_AT;
            }
        );

        return $this;
    }

    protected function getSortFields(): array
    {
        return ChargeListSortByEnum::getValues();
    }
}
