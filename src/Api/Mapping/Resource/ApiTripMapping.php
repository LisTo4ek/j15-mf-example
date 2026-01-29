<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Response\Resource\ApiSegment;
use App\Api\Response\Resource\ApiTrip;
use App\Entity\CheckoutTrip;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiTripMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromCheckoutTrip($config);
    }

    private function fromCheckoutTrip(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(CheckoutTrip::class, ApiTrip::class)
            ->forMember(
                'segments',
                Operation::mapFrom(
                    static fn (CheckoutTrip $trip, AutoMapperInterface $mapper) => $mapper->mapMultiple(
                        $trip->getSegments(),
                        ApiSegment::class
                    )
                )
            );
    }
}
