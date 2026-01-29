<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request;

final class FetchTransactionsRequest extends AmexRequest
{
    private function __construct(
        protected readonly string $orderId,
    ) {
    }

    public static function create(
        string $orderId,
    ): self {
        return new self($orderId);
    }
}
