<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Command;

final readonly class CaptureCommand
{
    private function __construct(
        public string $orderId,
        public string $transactionId,
    ) {
    }

    public static function create(
        string $orderId,
        string $transactionId,
    ): self {
        return new self($orderId, $transactionId);
    }
}
