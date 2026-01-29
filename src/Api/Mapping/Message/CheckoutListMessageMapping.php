<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Mapping\Message\Configurator\CheckoutListMessageConfigurator;
use App\Api\Request\ApiAdminCheckoutListRequest;
use App\Domain\Checkout\Message\CheckoutGetListMessage;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class CheckoutListMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiAdminCheckoutListRequest($config);
    }

    private function fromApiAdminCheckoutListRequest(AutoMapperConfigInterface $config): void
    {
        CheckoutListMessageConfigurator::create(
            $config->registerMapping(
                ApiAdminCheckoutListRequest::class,
                CheckoutGetListMessage::class,
            )
        )
            ->configureStatuses()
            ->configureDateFrom()
            ->configureDateTo()
            ->configureCreatedFrom()
            ->configureCreatedTo()
            ->configureSortBy()
            ->configureSortDir();
    }
}
