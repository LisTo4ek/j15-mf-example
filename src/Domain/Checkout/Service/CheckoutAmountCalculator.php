<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service;

use App\Domain\Checkout\Interfaces\CheckoutChargesHolderInterface;
use App\Domain\Checkout\Interfaces\CheckoutPaymentsHolderInterface;
use App\Entity\Checkout;

class CheckoutAmountCalculator
{
    public function getCapturedAmount(CheckoutChargesHolderInterface $holder): float
    {
        $amount = 0.0;

        foreach ($holder->getCharges() as $charge) {
            if ($charge->getType()->isPayment()) {
                $amount += $charge->getCapturedAmount() ?? 0.0;
            }
        }

        return $amount;
    }

    public function getTotalPaymentsDiscountAmount(CheckoutPaymentsHolderInterface $holder): float
    {
        $amount = 0.0;

        foreach ($holder->getPayments() as $payment) {
            if ($payment->getPaymentOption()->anyDiscount()) {
                $amount += $payment->getAmount();
            }
        }

        return $amount;
    }

    public function getTotalPaymentsChargingAmount(Checkout $checkout): float
    {
        return \max(.0, $checkout->getAmount() - $this->getTotalPaymentsDiscountAmount($checkout));
    }
}
