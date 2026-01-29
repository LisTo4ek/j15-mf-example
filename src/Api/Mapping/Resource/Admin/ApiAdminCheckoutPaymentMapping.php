<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Mapping\ApiMoneyMapper;
use App\Api\Response\Resource\Admin\ApiAdminCheckoutPayment;
use App\Api\Response\Resource\Admin\ApiAdminPaymentAffirm;
use App\Api\Response\Resource\Admin\ApiAdminPaymentCard;
use App\Api\Response\Resource\Admin\ApiAdminPaymentPoints;
use App\Api\Response\Resource\ApiPaymentPromoCode;
use App\Api\Response\Resource\ApiPaymentVoucher;
use App\Entity\CheckoutPayment;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;
use AutoMapperPlus\MappingOperation\Operation;

final class ApiAdminCheckoutPaymentMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromCheckoutPayment($config);
    }

    private function fromCheckoutPayment(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(CheckoutPayment::class, ApiAdminCheckoutPayment::class)
            ->forMember(
                'amount',
                Operation::mapFrom(
                    static fn (CheckoutPayment $payment) => ApiMoneyMapper::toApiMoney($payment->getAmount())
                )
            )
            ->forMember(
                'paymentCard',
                static fn (CheckoutPayment $payment, AutoMapperInterface $mapper) => $payment->getPaymentCard()
                    ? $mapper->map($payment->getPaymentCard(), ApiAdminPaymentCard::class)
                    : null
            )
            ->forMember(
                'paymentPoints',
                static fn (CheckoutPayment $payment, AutoMapperInterface $mapper) => $payment->getPaymentPoints()
                    ? $mapper->map($payment->getPaymentPoints(), ApiAdminPaymentPoints::class)
                    : null
            )
            ->forMember(
                'paymentAffirm',
                static fn (CheckoutPayment $payment, AutoMapperInterface $mapper) => $payment->getPaymentAffirm()
                    ? $mapper->map($payment->getPaymentAffirm(), ApiAdminPaymentAffirm::class)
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
