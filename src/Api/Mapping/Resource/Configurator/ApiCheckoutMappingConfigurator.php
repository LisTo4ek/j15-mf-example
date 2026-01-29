<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Configurator;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\ApiAddress;
use App\Api\Response\Resource\ApiCheckoutCharge;
use App\Api\Response\Resource\ApiCheckoutItem;
use App\Api\Response\Resource\ApiCheckoutPayment;
use App\Api\Response\Resource\ApiContact;
use App\Api\Response\Resource\ApiCustomer;
use App\Api\Response\Resource\ApiTrip;
use App\Domain\Checkout\Service\CheckoutAmountCalculator;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use App\Repository\NextStep\NextStepCheckoutRepository;
use App\Service\Link\NextStepLinkGeneratorService;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Configuration\MappingInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiCheckoutMappingConfigurator
{
    public MappingInterface $mapping;

    public function __construct(
        private readonly NextStepCheckoutRepository $nextStepCheckoutRepository,
        private readonly NextStepLinkGeneratorService $linkGeneratorService,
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
            Operation::mapTo(ApiCustomer::class)
        );

        return $this;
    }

    public function configureTrip(): self
    {
        $this->mapping->forMember(
            'trip',
            Operation::mapTo(ApiTrip::class)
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
                    ApiContact::class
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
                    ApiAddress::class
                )
            )
        );

        return $this;
    }

    public function configureItems(): self
    {
        $this->mapping->forMember(
            'items',
            Operation::mapCollectionTo(ApiCheckoutItem::class)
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
            Operation::mapCollectionTo(ApiCheckoutPayment::class)
        );

        return $this;
    }

    public function configureCharges(): self
    {
        $this->mapping->forMember(
            'charges',
            static function (Checkout $checkout, AutoMapperInterface $mapper): array {
                return $mapper->mapMultiple(
                    self::chargeFilter($checkout->getCharges()->toArray()),
                    ApiCheckoutCharge::class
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

    public function configuredDiscountAmount(): self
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

    public function configureConfirmUrl(): self
    {
        $this->mapping->forMember(
            'confirmUrl',
            function (Checkout $checkout): ?string {
                $confirmRequestId = $this->nextStepCheckoutRepository->find($checkout->getId()->toRfc4122());

                if (!$confirmRequestId) {
                    return null;
                }

                return $this->linkGeneratorService->generate($confirmRequestId);
            }
        );

        return $this;
    }

    /**
     * @param array<CheckoutCharge> $charges
     *
     * @return array<CheckoutCharge>
     */
    private static function chargeFilter(array $charges): array
    {
        return \array_filter(
            $charges,
            static fn (CheckoutCharge $charge) => $charge->getType() === CheckoutChargeType::PAYMENT
        );
    }
}
