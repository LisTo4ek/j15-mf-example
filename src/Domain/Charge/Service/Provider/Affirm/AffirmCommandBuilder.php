<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Affirm;

use App\Entity\CheckoutCharge;
use App\Entity\PaymentAffirm;
use App\Provider\Affirm\Command\CaptureCommand;
use App\Provider\Affirm\Command\FetchCommand;
use App\Provider\Affirm\Command\PaymentCommand;
use App\Provider\Affirm\Command\RefundCommand;
use App\Provider\Affirm\Command\VoidCommand;

class AffirmCommandBuilder
{
    public function authorize(CheckoutCharge $charge): PaymentCommand
    {
        /** @var PaymentAffirm $paymentAffirm */
        $paymentAffirm = $charge->getCheckoutPayment()->getPaymentAffirm();

        return PaymentCommand::create(
            $charge->getAmount(),
            $charge->getCurrency()->value,
            $paymentAffirm->getAffirmCheckoutId(),
            $paymentAffirm->getOrderId(),
            $charge->getOrderReference(),
        );
    }

    public function capture(CheckoutCharge $charge, string $transactionId): CaptureCommand
    {
        /** @var PaymentAffirm $paymentAffirm */
        $paymentAffirm = $charge->getCheckoutPayment()->getPaymentAffirm();

        return CaptureCommand::create(
            $paymentAffirm->getOrderId(),
            $transactionId,
        );
    }

    public function void(string $transactionId): VoidCommand
    {
        return VoidCommand::create(
            transactionId: $transactionId,
        );
    }

    public function refund(string $transactionId, float $amount): RefundCommand
    {
        return RefundCommand::create(
            transactionId: $transactionId,
            amount: $amount,
        );
    }

    public function fetch(string $chargeId): FetchCommand
    {
        return FetchCommand::create(
            transactionId: $chargeId,
        );
    }
}
