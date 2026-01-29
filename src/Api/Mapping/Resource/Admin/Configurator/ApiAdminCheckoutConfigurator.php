<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin\Configurator;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\Admin\ApiAdminAddress;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutCharge;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutItem;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutPayment;
use App\Api\Response\Resource\Admin\ApiAdminContact;
use App\Api\Response\Resource\Admin\ApiAdminCustomer;
use App\Api\Response\Resource\Admin\ApiAdminTrip;
use App\Domain\Checkout\Service\CheckoutAmountCalculator;
use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Configuration\MappingInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiAdminCheckoutConfigurator
{
    public MappingInterface $mapping;

    public function __construct(
        private readonly CheckoutAmountCalculator $capturedAmountCalculator,
    ) {
    }

    public function create(MappingInterface $mapping): self
    {
        $this->mapping = $mapping;

        return $this;
    }

    public function configureCustomer(): self
    {
        $this->mapping->forMember(
            'customer',
            Operation::mapTo(ApiAdminCustomer::class)
        );

        return $this;
    }

    public function configureTrip(): self
    {
        $this->mapping->forMember(
            'trip',
            Operation::mapTo(ApiAdminTrip::class)
        );

        return $this;
    }

    public function configureBillingContact(): self
    {
        $this->mapping->forMember(
            'billingContact',
            Operation::mapFrom(
                static fn (Checkout $checkout, AutoMapperInterface $mapper) => $mapper->map(
                    $checkout->getContact(),
                    ApiAdminContact::class
                )
            )
        );

        return $this;
    }

    public function configureBillingAddress(): self
    {
        $this->mapping->forMember(
            'billingAddress',
            Operation::mapFrom(
                static fn (Checkout $checkout, AutoMapperInterface $mapper) => $mapper->map(
                    $checkout->getAddress(),
                    ApiAdminAddress::class
                )
            )
        );

        return $this;
    }

    public function configureItems(): self
    {
        $this->mapping->forMember(
            'items',
            Operation::mapCollectionTo(ApiAdminCheckoutItem::class)
        );

        return $this;
    }

    public function configurePaymentOptions(): self
    {
        $this->mapping->forMember(
            'paymentOptions',
            Operation::mapFrom(
                static fn (Checkout $checkout) => \array_map(
                    static fn (PaymentOption $paymentOption) => $paymentOption->value,
                    $checkout->getPaymentOptions()
                )
            )
        );

        return $this;
    }

    public function configurePayments(): self
    {
        $this->mapping->forMember(
            'payments',
            Operation::mapCollectionTo(ApiAdminCheckoutPayment::class)
        );

        return $this;
    }

    public function configureCharges(): self
    {
        $this->mapping->forMember(
            'charges',
            static function (Checkout $checkout, AutoMapperInterface $mapper): array {
                return $mapper->mapMultiple(
                    $checkout->getCharges(),
                    ApiAdminCheckoutCharge::class
                );
            }
        );

        return $this;
    }

    public function configureAmount(): self
    {
        $this->mapping->forMember(
            'amount',
            Operation::mapFrom(
                static fn (Checkout $checkout) => ApiMoneyMapper::toApiMoney($checkout->getAmount())
            )
        );

        return $this;
    }

    public function configureCapturedAmount(): self
    {
        $this->mapping->forMember(
            'capturedAmount',
            Operation::mapFrom(
                fn (Checkout $checkout) => ApiMoneyMapper::toApiMoney(
                    $this->capturedAmountCalculator->getCapturedAmount($checkout)
                )
            )
        );

        return $this;
    }

    public function configureChargingAmount(): self
    {
        $this->mapping->forMember(
            'chargingAmount',
            Operation::mapFrom(
                fn (Checkout $checkout) => ApiMoneyMapper::toApiMoney(
                    $this->capturedAmountCalculator->getTotalPaymentsChargingAmount($checkout)
                )
            )
        );

        return $this;
    }

    public function configureDiscountAmount(): self
    {
        $this->mapping->forMember(
            'discountAmount',
            Operation::mapFrom(
                fn (Checkout $checkout) => ApiMoneyMapper::toApiMoney(
                    $this->capturedAmountCalculator->getTotalPaymentsDiscountAmount($checkout)
                )
            )
        );

        return $this;
    }
}
