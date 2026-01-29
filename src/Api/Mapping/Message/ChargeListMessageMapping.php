<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Mapping\Message\Configurator\ChargeListMessageConfigurator;
use App\Api\Request\ApiAdminCheckoutChargeListRequest;
use App\Domain\Charge\Message\GetListMessage;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class ChargeListMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiAdminCheckoutChargeListRequest($config);
    }

    private function fromApiAdminCheckoutChargeListRequest(AutoMapperConfigInterface $config): void
    {
        ChargeListMessageConfigurator::create(
            $config->registerMapping(
                ApiAdminCheckoutChargeListRequest::class,
                GetListMessage::class,
            )
        )
            ->configureFilter()
            ->configureSortBy()
            ->configureSortDir();
    }
}
