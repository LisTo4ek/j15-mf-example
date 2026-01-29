<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request;

use App\Provider\Common\Request\Resource\PaymentCard;

final class InitiateAuthenticationRequest extends AmexRequest
{
    private function __construct(
        public readonly string $orderId,
        public readonly string $transactionId,
        public readonly string $correlationId,
        public readonly string $currency,
        public readonly PaymentCard $card,
    ) {
    }

    public static function create(
        string $orderId,
        string $transactionId,
        string $currency,
        PaymentCard $card,
    ): self {
        return new self(
            $orderId,
            $transactionId,
            $transactionId,
            $currency,
            $card,
        );
    }
}
