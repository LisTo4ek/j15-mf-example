<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutChargeTotals;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final readonly class ApiAdminCheckoutChargeTotalsMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping('array', ApiAdminCheckoutChargeTotals::class)
            ->forMember(
                'totalAmount',
                static fn (array $item) => ApiMoneyMapper::toApiMoney((float) $item['totalAmount'])
            );
    }
}
