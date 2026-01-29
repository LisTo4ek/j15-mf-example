<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Command;

final readonly class PaymentIntentSearchCommand
{
    private function __construct(
        public string $merchantId,
        public ?string $status,
    ) {
    }

    public static function create(
        string $merchantId,
        ?string $status = null,
    ): self {
        return new self($merchantId, $status);
    }
}
