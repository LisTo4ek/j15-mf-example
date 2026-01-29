<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Builder;

use App\Entity\PaymentVoucher;

class PaymentVoucherFactory
{
    public static function create(string $code): PaymentVoucher
    {
        return new PaymentVoucher($code);
    }
}
