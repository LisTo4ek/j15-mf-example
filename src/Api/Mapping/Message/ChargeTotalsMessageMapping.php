<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Mapping\Message\Configurator\ChargeTotalsMessageConfigurator;
use App\Api\Request\ApiAdminCheckoutChargeTotalsRequest;
use App\Domain\Charge\Message\GetTotalsMessage;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class ChargeTotalsMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiAdminCheckoutChargeTotalsRequest($config);
    }

    private function fromApiAdminCheckoutChargeTotalsRequest(AutoMapperConfigInterface $config): void
    {
        ChargeTotalsMessageConfigurator::create(
            $config->registerMapping(
                ApiAdminCheckoutChargeTotalsRequest::class,
                GetTotalsMessage::class,
            )
        )
            ->configureFilter();
    }
}
