<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Dto;

final readonly class StripeChargeDto
{
    public function __construct(
        public string $id,
        public float $amount,
        public StripeTransactionStatus $status,
        public bool $paid,
        public bool $captured,
        public bool $refunded,
    ) {
    }
}
