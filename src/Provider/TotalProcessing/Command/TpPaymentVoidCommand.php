<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Command;

final readonly class TpPaymentVoidCommand
{
    public function __construct(
        public string $paymentId,
    ) {
    }
}
