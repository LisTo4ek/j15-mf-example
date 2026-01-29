<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Command;

final readonly class CreateSourceCommand
{
    private function __construct(
        public float $amount,
        public string $currency,
        public string $number,
        public string $expMonth,
        public string $expYear,
        public string $cvv,
        public string $cardholderName,
        public string $email,
    ) {
    }

    public static function create(
        float $amount,
        string $currency,
        string $number,
        string $expiryMonth,
        string $expiryYear,
        string $cvv,
        string $cardholderName,
        string $email,
    ): self {
        return new self(
            $amount,
            $currency,
            $number,
            $expiryMonth,
            $expiryYear,
            $cvv,
            $cardholderName,
            $email
        );
    }
}
