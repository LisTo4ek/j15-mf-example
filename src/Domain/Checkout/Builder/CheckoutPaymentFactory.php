<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use App\Entity\PaymentAffirm;
use App\Entity\PaymentCard;
use App\Entity\PaymentPoints;
use App\Entity\PaymentPromoCode;
use App\Entity\PaymentVoucher;

abstract class CheckoutPaymentFactory
{
    public static function create(
        Checkout $checkout,
        PaymentOption $paymentOption,
        float $amount,
        ?CheckoutPayment $createdFrom,
        ?PaymentCard $paymentCard,
        ?PaymentPoints $paymentPoints,
        ?PaymentAffirm $paymentAffirm,
        ?PaymentVoucher $paymentVoucher,
        ?PaymentPromoCode $paymentPromoCode,
    ): CheckoutPayment {
        return new CheckoutPayment(
            $checkout,
            $paymentOption,
            $amount,
            $createdFrom,
            $paymentCard,
            $paymentPoints,
            $paymentAffirm,
            $paymentVoucher,
            $paymentPromoCode,
        );
    }
}
