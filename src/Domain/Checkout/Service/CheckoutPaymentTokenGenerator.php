<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service;

use App\Entity\CheckoutPayment;

class CheckoutPaymentTokenGenerator
{
    private const PREFIX = 'RBA';
    private const TOKEN_LEN = 40;

    /**
     * @throws \Exception
     */
    public function generate(CheckoutPayment $payment): string
    {
        $bytes = \random_bytes(self::TOKEN_LEN);

        return \sprintf(
            '%s$%d-%s',
            self::PREFIX,
            $payment->getId(),
            \bin2hex($bytes)
        );
    }
}
