<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Dto;

final readonly class PaymentVerificationContentDto
{
    private function __construct(
        public string $id,
        public int $paymentId,
        public ?string $provider,
        public ?string $returnUrl,
        public ?int $chargeId,
    ) {
    }

    public static function create(
        string $id,
        int $paymentId,
        ?string $provider,
        ?string $returnUrl,
        ?int $chargeId
    ): self {
        return new self(
            $id,
            $paymentId,
            $provider,
            $returnUrl,
            $chargeId
        );
    }
}
