<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Command;

final readonly class FetchCommand
{
    private function __construct(
        public string $transactionId,
    ) {
    }

    public static function create(
        string $transactionId,
    ): self {
        return new self($transactionId);
    }
}
