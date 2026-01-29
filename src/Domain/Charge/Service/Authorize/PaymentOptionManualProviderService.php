<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Authorize;

use App\Entity\Enum\PaymentOption;

class PaymentOptionManualProviderService
{
    public function isSupported(PaymentOption $paymentOption): bool
    {
        if ($paymentOption === PaymentOption::AFFIRM) {
            return false;
        }

        if ($paymentOption === PaymentOption::PAY_BY_BANK) {
            return false;
        }

        return true;
    }
}
