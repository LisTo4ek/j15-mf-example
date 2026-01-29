<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Command;

final readonly class PaymentIntentRefundCommand
{
    private function __construct(
        public string $paymentIntentId,
        public float $amount,
    ) {
    }

    public static function create(
        string $paymentIntentId,
        float $amount,
    ): self {
        return new self($paymentIntentId, $amount);
    }
}
