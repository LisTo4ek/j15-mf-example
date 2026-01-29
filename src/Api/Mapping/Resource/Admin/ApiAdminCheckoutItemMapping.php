<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutItem;
use App\Entity\CheckoutItem;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiAdminCheckoutItemMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromCheckoutItem($config);
    }

    private function fromCheckoutItem(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(CheckoutItem::class, ApiAdminCheckoutItem::class)
            ->forMember(
                'amount',
                Operation::mapFrom(static fn (CheckoutItem $item) => ApiMoneyMapper::toApiMoney($item->getAmount()))
            );
    }
}
