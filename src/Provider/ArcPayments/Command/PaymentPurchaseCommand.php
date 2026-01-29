<?php

declare(strict_types=1);

namespace App\Provider\ArcPayments\Command;

final readonly class PaymentPurchaseCommand
{
    protected function __construct(
        public string $orderId,
        public ?string $transactionReference,
        public float $amount,
        public string $currency,
        public string $cardholderName,
        public string $number,
        public string $expMonth,
        public string $expYear,
        public string $cvv,
        public ?string $bookingReference,
        public ?string $travelAgentCode,
        public ?string $travelAgentName,
    ) {
    }

    public static function create(
        string $orderId,
        ?string $transactionReference,
        float $amount,
        string $currency,
        string $cardholderName,
        string $number,
        string $expMonth,
        string $expYear,
        string $cvv,
        ?string $bookingReference = null,
        ?string $travelAgentCode = null,
        ?string $travelAgentName = null,
    ): self {
        return new self(
            $orderId,
            $transactionReference,
            $amount,
            $currency,
            $cardholderName,
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $bookingReference,
            $travelAgentCode,
            $travelAgentName
        );
    }
}
