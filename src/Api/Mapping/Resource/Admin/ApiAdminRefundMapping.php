<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Response\Resource\Admin\ApiAdminRefund;
use App\Entity\Refund;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use Symfony\Component\Uid\Uuid;

final class ApiAdminRefundMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromRefundEntity($config);
    }

    private function fromRefundEntity(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(Refund::class, ApiAdminRefund::class)
            ->forMember(
                'checkoutId',
                static function (Refund $refund): Uuid {
                    return $refund->getCheckout()->getId();
                }
            )
            ->forMember(
                'chargeId',
                static function (Refund $refund): ?int {
                    return $refund->getCheckoutCharge()->getId();
                }
            )
            ->forMember(
                'amount',
                static function (Refund $refund): int {
                    return (int) $refund->getAmount() * 100;
                }
            );
    }
}
