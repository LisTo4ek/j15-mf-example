<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Request\Resource\ApiTrip;
use App\Domain\Checkout\Dto\SegmentDto;
use App\Domain\Checkout\Dto\TripDto;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class TripDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiTrip($config);
    }

    private function fromApiTrip(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiTrip::class, TripDto::class)
            ->forMember(
                'segments',
                static function (ApiTrip $trip, AutoMapperInterface $mapper): array {
                    return $trip->segments ? $mapper->mapMultiple($trip->segments, SegmentDto::class) : [];
                }
            );
    }
}
