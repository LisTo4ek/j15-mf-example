<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Mapping\Resource\Admin\Configurator\ApiAdminCheckoutConfigurator;
use App\Api\Response\Resource\Admin\ApiAdminCheckout;
use App\Entity\Checkout;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final readonly class ApiAdminCheckoutMapping implements AutoMapperConfiguratorInterface
{
    public function __construct(
        private ApiAdminCheckoutConfigurator $configurator,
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
                ApiAdminCheckout::class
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
            ->configureDiscountAmount();
    }
}
