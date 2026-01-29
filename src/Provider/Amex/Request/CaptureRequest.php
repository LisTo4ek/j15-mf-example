<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request;

use App\Provider\Amex\Dto\AmexPassengerDto;

final class CaptureRequest extends AmexRequest
{
    /**
     * @param array<AmexPassengerDto>|null $passenger
     */
    private function __construct(
        public readonly string $orderId,
        public readonly string $transactionId,
        public readonly string $transactionReference,
        public readonly float $amount,
        public readonly string $currency,
        public readonly ?string $correlationId,
        protected readonly ?string $bookingReference,
        protected readonly ?string $travelAgentCode,
        protected readonly ?string $travelAgentName,
        protected readonly ?string $documentType,
        protected readonly ?array $passenger,
    ) {
    }

    /**
     * @param array<AmexPassengerDto>|null $passenger
     */
    public static function create(
        string $orderId,
        string $transactionId,
        string $transactionReference,
        float $amount,
        string $currency,
        ?string $correlationId,
        ?string $bookingReference = null,
        ?string $travelAgentCode = null,
        ?string $travelAgentName = null,
        ?string $documentType = null,
        ?array $passenger = null,
    ): self {
        return new self(
            $orderId,
            $transactionId,
            $transactionReference,
            $amount,
            $currency,
            $correlationId,
            $bookingReference,
            $travelAgentCode,
            $travelAgentName,
            $documentType,
            $passenger
        );
    }
}
