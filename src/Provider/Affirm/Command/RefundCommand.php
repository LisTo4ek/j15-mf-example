<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Command;

final readonly class RefundCommand
{
    private function __construct(
        public string $transactionId,
        public float $amount
    ) {
    }

    public static function create(
        string $transactionId,
        float $amount
    ): self {
        return new self($transactionId, $amount);
    }
}
