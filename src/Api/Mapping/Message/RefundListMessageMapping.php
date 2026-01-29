<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Mapping\Message\Configurator\RefundListMessageConfigurator;
use App\Api\Request\ApiAdminRefundListRequest;
use App\Domain\Refund\Message\RefundGetListMessage;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class RefundListMessageMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiAdminRefundListRequest($config);
    }

    private function fromApiAdminRefundListRequest(AutoMapperConfigInterface $config): void
    {
        RefundListMessageConfigurator::create(
            $config->registerMapping(
                ApiAdminRefundListRequest::class,
                RefundGetListMessage::class,
            )
        )
            ->configureIds()
            ->configureStatuses()
            ->configureDateFrom()
            ->configureDateTo()
            ->configureSortBy()
            ->configureSortDir();
    }
}
