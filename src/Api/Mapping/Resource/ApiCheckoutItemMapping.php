<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\ApiCheckoutItem;
use App\Entity\CheckoutItem;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiCheckoutItemMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromCheckoutItem($config);
    }

    private function fromCheckoutItem(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(CheckoutItem::class, ApiCheckoutItem::class)
            ->forMember(
                'amount',
                Operation::mapFrom(static fn (CheckoutItem $item) => ApiMoneyMapper::toApiMoney($item->getAmount()))
            );
    }
}
