<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Request\Resource\ApiAffirmDetails;
use App\Domain\Checkout\Dto\AffirmDetailsDto;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class AffirmDetailsDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiAffirmDetails($config);
    }

    private function fromApiAffirmDetails(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiAffirmDetails::class, AffirmDetailsDto::class)
            ->forMember(
                'affirmCheckoutId',
                Operation::fromProperty('checkoutId')
            );
    }
}
