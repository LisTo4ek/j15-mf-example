<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Command;

final readonly class PaymentCommand
{
    private function __construct(
        public bool $capture,
        public string $transactionId,
        public float $amount,
        public string $currency,
        public string $number,
        public string $expMonth,
        public string $expYear,
        public string $cvv,
        public ?string $cardholderName,
        public bool $request3ds,
        public ?string $email,
        public ?string $zip,
        public ?string $line1,
        public ?string $line2,
        public ?string $country,
        public ?string $city,
        public ?string $state,
        public ?string $ip,
        public ?string $userAgent,
        public ?string $descriptorSuffix,
    ) {
    }

    public static function create(
        bool $capture,
        string $transactionId,
        float $amount,
        string $currency,
        string $number,
        string $expMonth,
        string $expYear,
        string $cvv,
        ?string $cardholderName = null,
        bool $request3ds = false,
        ?string $email = null,
        ?string $zip = null,
        ?string $line1 = null,
        ?string $line2 = null,
        ?string $country = null,
        ?string $city = null,
        ?string $state = null,
        ?string $ip = null,
        ?string $userAgent = null,
        ?string $descriptorSuffix = null,
    ): self {
        return new self(
            $capture,
            $transactionId,
            $amount,
            $currency,
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $cardholderName,
            $request3ds,
            $email,
            $zip,
            $line1,
            $line2,
            $country,
            $city,
            $state,
            $ip,
            $userAgent,
            $descriptorSuffix
        );
    }
}
