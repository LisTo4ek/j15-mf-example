<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Dto;

final readonly class StripeCancelResultDto
{
    public function __construct(
        public string $paymentIntentId,
        public StripeTransactionStatus $status,
        public ?StripePaymentIntentStatus $paymentIntentStatus = null,
        public ?\DateTimeImmutable $created = null,
        public ?string $refundId = null,
        public ?string $declineReason = null,
        public int $amount = 0,
    ) {
    }
}
