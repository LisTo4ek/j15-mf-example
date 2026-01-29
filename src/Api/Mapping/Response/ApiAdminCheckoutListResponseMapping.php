<?php

declare(strict_types=1);

namespace App\Api\Mapping\Response;

use App\Api\Response\ApiAdminCheckoutListResponse;
use App\Api\Response\Resource\Admin\ApiAdminCheckout;
use App\Repository\Paginator\DoctrinePaginator;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class ApiAdminCheckoutListResponseMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromDoctrinePaginator($config);
    }

    private function fromDoctrinePaginator(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(DoctrinePaginator::class, ApiAdminCheckoutListResponse::class)
            ->forMember(
                'total',
                static fn (DoctrinePaginator $paginator): int => $paginator->count()
            )
            ->forMember(
                'data',
                static fn (DoctrinePaginator $paginator, AutoMapperInterface $mapper): array => $mapper->mapMultiple(
                    $paginator->getIterator(),
                    ApiAdminCheckout::class
                )
            );
    }
}
