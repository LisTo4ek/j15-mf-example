<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutStatus;

class CheckoutStatusService
{
    public const array ALLOW_TO_CANCEL_STATUSES = [
        CheckoutStatus::CREATED,
        CheckoutStatus::INITIALIZED,
    ];

    public function __construct(
        private readonly CheckoutStatusDeterminatorService $determinator
    ) {
    }

    public function allowedToCancel(Checkout $checkout): bool
    {
        return \in_array(
            $checkout->getStatus(),
            self::ALLOW_TO_CANCEL_STATUSES,
            true,
        );
    }

    /**
     * @throws \LogicException
     */
    public function cancel(Checkout $checkout): void
    {
        if (!$this->allowedToCancel($checkout)) {
            throw new \LogicException('Checkout can not be canceled');
        }

        $checkout->setStatus(CheckoutStatus::CANCELED);
        /** @var CheckoutPayment $payment */
        foreach ($checkout->getPayments() as $payment) {
            $payment->setStatus(CheckoutStatus::CANCELED);
            /** @var CheckoutCharge $charge */
            foreach ($payment->getCharges() as $charge) {
                $charge->setStatus(CheckoutChargeStatus::CANCELED);
            }
        }
    }

    public function refresh(Checkout $checkout): CheckoutStatus
    {
        $status = $this->determinator->determine($checkout);
        $checkout->setStatus($status);
        /** @var CheckoutPayment $payment */
        foreach ($checkout->getPayments() as $payment) {
            $paymentStatus = $this->determinator->determine($payment);
            $payment->setStatus($paymentStatus);
        }

        return $status;
    }
}
