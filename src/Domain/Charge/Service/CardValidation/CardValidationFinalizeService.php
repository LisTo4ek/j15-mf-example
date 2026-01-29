<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CardValidation;

use App\Entity\CheckoutCharge;

class CardValidationFinalizeService
{
    public function finalize(CheckoutCharge $charge): bool
    {
        $payment = $charge->getCheckoutPayment();
        $status = $payment->getCardValidation();

        if (!$status || !$charge->getType()->isCardValidation()) {
            return false;
        }

        $cardValidationStatus = CardValidationStatusDeterminateService::matchStatus($charge->getStatus());
        if ($cardValidationStatus !== $status) {
            $payment->setCardValidation($cardValidationStatus);

            return true;
        }

        return false;
    }
}
