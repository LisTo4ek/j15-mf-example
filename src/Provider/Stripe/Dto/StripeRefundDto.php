<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Dto;

final readonly class StripeRefundDto
{
    public function __construct(
        public string $id,
        public int $amount,
        public StripeTransactionStatus $status,
        public ?\DateTimeImmutable $created,
    ) {
    }
}
