<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Response\Resource\Admin\ApiAdminPaymentCard;
use App\Entity\PaymentCard;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiAdminPaymentCardMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(PaymentCard::class, ApiAdminPaymentCard::class)
            ->forMember(
                'cvvHash',
                Operation::mapFrom(
                    static fn (PaymentCard $paymentCard) => $paymentCard->getCvvHash()
                )
            );
    }
}
