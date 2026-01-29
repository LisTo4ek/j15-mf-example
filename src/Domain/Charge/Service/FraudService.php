<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service;

use App\Domain\Charge\Service\Void\VoidService;
use App\Entity\CheckoutCharge;

class FraudService
{
    public function __construct(
        private readonly ChargeUpdateService $chargeUpdateService,
        private readonly VoidService $voidService,
        private readonly bool $strict3DSMode,
    ) {
    }

    public function validate(CheckoutCharge $charge): bool
    {
        if (!$this->strict3DSMode && !$charge->isRisky()) {
            return false;
        }

        if (!$charge->getType()->isPayment() && !$charge->getType()->isCardValidation()) {
            return false;
        }

        if (!$charge->getPaymentOption()->isCard()) {
            return false;
        }

        if (!$charge->getStatus()->isAuthorized()) {
            return false;
        }

        if ($charge->getStatus3ds()?->isAuthenticated()) {
            return false;
        }

        $this->chargeUpdateService->autoVoidCharge($charge);
        $this->voidService->void($charge);

        return true;
    }
}
