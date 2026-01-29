<?php

declare(strict_types=1);

namespace App\Provider\Amex\Command;

final readonly class AmexVoidCommand
{
    public function __construct(
        public string $orderId,
        public string $transactionId,
        public string $transactionReference,
    ) {
    }
}
