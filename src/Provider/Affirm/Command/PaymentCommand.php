<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Command;

final readonly class PaymentCommand
{
    private function __construct(
        public float $amount,
        public string $currency,
        public string $checkoutId,
        public string $orderId,
        public string $referenceId,
    ) {
    }

    public static function create(
        float $amount,
        string $currency,
        string $checkoutId,
        string $orderId,
        string $referenceId,
    ): self {
        return new self($amount, $currency, $checkoutId, $orderId, $referenceId);
    }
}
