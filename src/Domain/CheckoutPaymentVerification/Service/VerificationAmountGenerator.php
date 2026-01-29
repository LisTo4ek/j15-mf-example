<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Service;

class VerificationAmountGenerator
{
    private const MIN_AMOUNT = 51;
    private const MAX_AMOUNT = 199;
    private const DECIMALS = 2;

    public function generate(): float
    {
        $amount = \rand(self::MIN_AMOUNT, self::MAX_AMOUNT);

        return \round($amount / 100.0, self::DECIMALS);
    }
}
