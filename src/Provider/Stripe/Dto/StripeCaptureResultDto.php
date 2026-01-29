<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Dto;

final readonly class StripeCaptureResultDto
{
    private function __construct(
        public string $transactionId,
        public StripeTransactionStatus $status,
        public ?StripePaymentIntentStatus $paymentIntentStatus,
        public ?string $declineReason,
        public ?int $amount,
    ) {
    }

    public static function create(
        string $transactionId,
        StripeTransactionStatus $status,
        ?StripePaymentIntentStatus $paymentIntentStatus = null,
        ?string $declineReason = null,
        ?int $amount = null,
    ): self {
        return new self(
            $transactionId,
            $status,
            $paymentIntentStatus,
            $declineReason,
            $amount,
        );
    }
}
