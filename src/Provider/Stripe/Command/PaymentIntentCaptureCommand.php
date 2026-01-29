<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Command;

final readonly class PaymentIntentCaptureCommand
{
    private function __construct(
        public string $paymentIntentId,
        public string $transactionId,
        public ?float $amount,
        public ?string $currency,
    ) {
    }

    public static function create(
        string $paymentIntentId,
        string $transactionId,
        ?float $amount = null,
        ?string $currency = null,
    ): self {
        return new self($paymentIntentId, $transactionId, $amount, $currency);
    }
}
