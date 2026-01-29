<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Command;

final readonly class PaymentIntentFetchTransactionCommand
{
    private function __construct(
        public string $paymentIntentId,
    ) {
    }

    public static function create(string $paymentIntentId): self
    {
        return new self($paymentIntentId);
    }
}
