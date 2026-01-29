<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Command;

final readonly class TpPaymentCaptureCommand
{
    public function __construct(
        public string $paymentId,
        public float $amount,
        public string $currency
    ) {
    }
}
