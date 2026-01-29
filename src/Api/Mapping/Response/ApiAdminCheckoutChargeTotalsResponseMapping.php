<?php

declare(strict_types=1);

namespace App\Api\Mapping\Response;

use App\Api\Response\ApiAdminCheckoutChargeTotalsResponse;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutChargeTotals;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final class ApiAdminCheckoutChargeTotalsResponseMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromDoctrineMutator($config);
    }

    private function fromDoctrineMutator(AutoMapperConfigInterface $config): void
    {
        $config
            ->registerMapping(CheckoutChargeDoctrineMutator::class, ApiAdminCheckoutChargeTotalsResponse::class)
            ->forMember(
                'data',
                static function (CheckoutChargeDoctrineMutator $mutator, AutoMapperInterface $mapper): array {
                    return $mapper->mapMultiple(
                        $mutator->render()->execute() ?? [],
                        ApiAdminCheckoutChargeTotals::class
                    );
                }
            );
    }
}
