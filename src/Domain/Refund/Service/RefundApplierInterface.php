<?php

declare(strict_types=1);

namespace App\Domain\Refund\Service;

use App\Entity\Enum\PaymentOption;

interface RefundApplierInterface extends RefundInterface
{
    public function hasSupport(PaymentOption $paymentOption): bool;
}
