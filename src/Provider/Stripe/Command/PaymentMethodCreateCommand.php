<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Command;

final readonly class PaymentMethodCreateCommand
{
    private function __construct(
        public string $number,
        public string $expMonth,
        public string $expYear,
        public string $cvv,
        public ?string $cardholderName,
        public ?string $email,
        public ?string $zip,
        public ?string $line1,
        public ?string $line2,
        public ?string $country,
        public ?string $city,
        public ?string $state,
    ) {
    }

    public static function create(
        string $number,
        string $expMonth,
        string $expYear,
        string $cvv,
        ?string $cardholderName = null,
        ?string $email = null,
        ?string $zip = null,
        ?string $line1 = null,
        ?string $line2 = null,
        ?string $country = null,
        ?string $city = null,
        ?string $state = null,
    ): self {
        return new self(
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $cardholderName,
            $email,
            $zip,
            $line1,
            $line2,
            $country,
            $city,
            $state
        );
    }
}
