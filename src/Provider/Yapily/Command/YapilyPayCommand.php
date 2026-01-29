<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Command;

use App\Entity\Enum\Currency;

final readonly class YapilyPayCommand
{
    public function __construct(
        public string $paymentIdempotencyId,
        public string $paymentReference,
        public float $amount,
        public Currency $currency,
    ) {
    }
}
