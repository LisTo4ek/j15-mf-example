<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Response\Resource\ApiPointsCard;
use App\Entity\PointsCard;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class ApiPointsCardMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromPointsCard($config);
    }

    private function fromPointsCard(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(PointsCard::class, ApiPointsCard::class)
            ->forMember(
                'pointsType',
                static fn (PointsCard $pointsCard): string => $pointsCard->getPoints()->getType()
            );
    }
}
