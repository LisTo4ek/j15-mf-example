<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Resource;

final readonly class AmountDetails
{
    private function __construct(
        public float $amountToPay,
        public string $currency,
    ) {
    }

    public static function create(
        float $amountToPay,
        string $currency,
    ): self {
        return new self($amountToPay, $currency);
    }
}
