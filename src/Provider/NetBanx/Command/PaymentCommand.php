<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Command;

final readonly class PaymentCommand
{
    private function __construct(
        public float $amount,
        public string $currency,
        public string $merchantRefNumber,
        public string $number,
        public string $expMonth,
        public string $expYear,
        public string $cvv,
        public ?string $cardholderName,
        public string $zip,
        public ?string $country,
        public ?string $state,
        public ?string $city,
        public ?string $line1,
        public ?string $email
    ) {
    }

    public static function create(
        float $amount,
        string $currency,
        string $merchantRefNumber,
        string $number,
        string $expMonth,
        string $expYear,
        string $cvv,
        ?string $cardholderName,
        string $zip,
        ?string $country,
        ?string $state,
        ?string $city = null,
        ?string $line1 = null,
        ?string $email = null,
    ): self {
        return new self(
            $amount,
            $currency,
            $merchantRefNumber,
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $cardholderName,
            $zip,
            $country,
            $state,
            $city,
            $line1,
            $email
        );
    }
}
