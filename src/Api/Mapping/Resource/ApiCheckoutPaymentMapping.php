<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\ApiCheckoutPayment;
use App\Api\Response\Resource\ApiPaymentCard;
use App\Api\Response\Resource\ApiPaymentPoints;
use App\Api\Response\Resource\ApiPaymentPromoCode;
use App\Api\Response\Resource\ApiPaymentVoucher;
use App\Entity\CheckoutPayment;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiCheckoutPaymentMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromCheckoutPayment($config);
    }

    private function fromCheckoutPayment(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(CheckoutPayment::class, ApiCheckoutPayment::class)
            ->forMember(
                'amount',
                Operation::mapFrom(
                    static fn (CheckoutPayment $payment) => ApiMoneyMapper::toApiMoney($payment->getAmount())
                )
            )
            ->forMember(
                'paymentCard',
                static fn (CheckoutPayment $payment, AutoMapperInterface $mapper) => $payment->getPaymentCard()
                    ? $mapper->map($payment->getPaymentCard(), ApiPaymentCard::class)
                    : null
            )
            ->forMember(
                'paymentPoints',
                static fn (CheckoutPayment $payment, AutoMapperInterface $mapper) => $payment->getPaymentPoints()
                    ? $mapper->map($payment->getPaymentPoints(), ApiPaymentPoints::class)
                    : null
            )
            ->forMember(
                'paymentVoucher',
                static fn (CheckoutPayment $payment, AutoMapperInterface $mapper) => $payment->getPaymentVoucher()
                    ? $mapper->map($payment->getPaymentVoucher(), ApiPaymentVoucher::class)
                    : null
            )
            ->forMember(
                'paymentPromoCode',
                static fn (CheckoutPayment $payment, AutoMapperInterface $mapper) => $payment->getPaymentPromoCode()
                    ? $mapper->map($payment->getPaymentPromoCode(), ApiPaymentPromoCode::class)
                    : null
            );
    }
}
