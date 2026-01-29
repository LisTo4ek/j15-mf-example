<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Response\Resource\Admin\ApiAdminPaymentCard;
use App\Api\Response\Resource\ApiPaymentCard;
use App\Entity\PaymentCard;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\Exception\UnregisteredMappingException;

final class ApiPaymentCardMapping implements AutoMapperConfiguratorInterface
{
    /**
     * @throws UnregisteredMappingException
     */
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromPaymentCard($config);
    }

    /**
     * @throws UnregisteredMappingException
     */
    private function fromPaymentCard(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(PaymentCard::class, ApiPaymentCard::class)
            ->copyFrom(PaymentCard::class, ApiAdminPaymentCard::class);
    }
}
