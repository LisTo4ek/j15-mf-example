<?php

declare(strict_types=1);

namespace App\Api\Mapping\Message;

use App\Api\Mapping\Message\Configurator\RefundCreateMessageConfigurator;
use App\Api\Request\ApiAdminRefundCreateRequest;
use App\Domain\Refund\Message\RefundCreateMessage;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final readonly class RefundCreateMessageMapping implements AutoMapperConfiguratorInterface
{
    public function __construct(
        private RefundCreateMessageConfigurator $configurator,
    ) {
    }

    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiAdminCreateRequest($config);
    }

    private function fromApiAdminCreateRequest(AutoMapperConfigInterface $config): void
    {
        $this->configurator->create(
            $config->registerMapping(
                ApiAdminRefundCreateRequest::class,
                RefundCreateMessage::class
            )
        )
            ->configureCheckout()
            ->configureCharge()
            ->configureAmount()
            ->configureProvider()
            ->configureIdempotencyKey();
    }
}
