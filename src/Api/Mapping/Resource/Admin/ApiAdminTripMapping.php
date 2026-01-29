<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Response\Resource\Admin\ApiAdminSegment;
use App\Api\Response\Resource\Admin\ApiAdminTrip;
use App\Entity\CheckoutTrip;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiAdminTripMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromCheckoutTrip($config);
    }

    private function fromCheckoutTrip(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(CheckoutTrip::class, ApiAdminTrip::class)
            ->forMember(
                'segments',
                Operation::mapFrom(
                    static fn (CheckoutTrip $trip, AutoMapperInterface $mapper) => $mapper->mapMultiple(
                        $trip->getSegments(),
                        ApiAdminSegment::class
                    )
                )
            );
    }
}
