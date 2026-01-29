<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Command;

final readonly class PaymentRefundCommand
{
    private function __construct(
        public string $paymentId,
        public float $amount,
        public string $currency
    ) {
    }

    public static function create(
        string $paymentId,
        float $amount,
        string $currency
    ): self {
        return new self($paymentId, $amount, $currency);
    }
}
