<?php

declare(strict_types=1);

namespace App\Api\Mapping\Dto;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Request\Resource\ApiCheckoutItem;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Entity\Enum\CheckoutItemType;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class CheckoutItemDtoMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromApiCheckoutItem($config);
    }

    private function fromApiCheckoutItem(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(ApiCheckoutItem::class, CheckoutItemDto::class)
            ->forMember(
                'type',
                static fn (ApiCheckoutItem $item) => CheckoutItemType::from($item->type ?? '')
            )
            ->forMember(
                'amount',
                Operation::mapFrom(
                    static fn (ApiCheckoutItem $item) => ApiMoneyMapper::fromApiMoney(
                        $item->amount ?? 0
                    )
                )
            );
    }
}
