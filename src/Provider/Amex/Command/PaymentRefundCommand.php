<?php

declare(strict_types=1);

namespace App\Provider\Amex\Command;

use App\Provider\Amex\Dto\AmexPassengerDto;
use App\Provider\Amex\Dto\AmexPaymentsTravelDto;

readonly class PaymentRefundCommand
{
    /**
     * @param array<AmexPassengerDto>|null $passengers
     */
    protected function __construct(
        public string $orderId,
        public string $transactionReference,
        public float $amount,
        public string $currency,
        public ?string $correlationId,
        public ?AmexPaymentsTravelDto $travel,
        public ?string $documentType,
        public ?array $passengers,
    ) {
    }

    /**
     * @param array<AmexPassengerDto>|null $passengers
     */
    public static function create(
        string $orderId,
        string $transactionReference,
        float $amount,
        string $currency,
        ?string $correlationId = null,
        ?AmexPaymentsTravelDto $travel = null,
        ?string $documentType = null,
        ?array $passengers = null,
    ): self {
        return new self(
            $orderId,
            $transactionReference,
            $amount,
            $currency,
            $correlationId,
            $travel,
            $documentType,
            $passengers
        );
    }
}
