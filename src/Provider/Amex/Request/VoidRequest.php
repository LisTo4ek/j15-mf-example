<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request;

final class VoidRequest extends AmexRequest
{
    private function __construct(
        public readonly string $orderId,
        public readonly string $transactionId,
        public readonly string $transactionReference,
    ) {
    }

    public static function create(
        string $orderId,
        string $transactionId,
        string $transactionReference,
    ): self {
        return new self($orderId, $transactionId, $transactionReference);
    }
}
