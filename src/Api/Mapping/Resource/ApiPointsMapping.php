<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Response\Resource\ApiPoints;
use App\Api\Response\Resource\ApiPointsCard;
use App\Entity\Points;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class ApiPointsMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromPoints($config);
    }

    private function fromPoints(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(Points::class, ApiPoints::class)
            ->forMember(
                'cardTypes',
                static fn (Points $points, AutoMapperInterface $mapper): array => $mapper->mapMultiple(
                    $points->getPointsCards(),
                    ApiPointsCard::class
                )
            );
    }
}
