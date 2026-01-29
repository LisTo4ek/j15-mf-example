<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Mapping\Resource\Configurator\ApiCheckoutMappingConfigurator;
use App\Api\Response\Resource\ApiCheckout;
use App\Entity\Checkout;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final readonly class ApiCheckoutMapping implements AutoMapperConfiguratorInterface
{
    public function __construct(
        private ApiCheckoutMappingConfigurator $configurator,
    ) {
    }

    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromCheckout($config);
    }

    private function fromCheckout(AutoMapperConfigInterface $config): void
    {
        $this->configurator->create(
            $config->registerMapping(
                Checkout::class,
                ApiCheckout::class
            )
        )
            ->configureCustomer()
            ->configureTrip()
            ->configureBillingContact()
            ->configureBillingAddress()
            ->configureItems()
            ->configurePaymentOptions()
            ->configurePayments()
            ->configureCharges()
            ->configureAmount()
            ->configureCapturedAmount()
            ->configureChargingAmount()
            ->configuredDiscountAmount()
            ->configureConfirmUrl();
    }
}
