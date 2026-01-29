<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Request\Resource\ApiCardTokenDetails;
use App\Domain\Checkout\Dto\CardTokenDetailsDto;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class CardTokenDetailsDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiCardTokenDetails($config);
    }

    private function fromApiCardTokenDetails(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiCardTokenDetails::class, CardTokenDetailsDto::class);
    }
}
