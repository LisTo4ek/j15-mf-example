<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Dto;

final readonly class PaymentVerificationInitDto
{
    private function __construct(
        public string $contentId,
        public string $verificationUrl,
    ) {
    }

    public static function create(
        string $contentId,
        string $verificationUrl,
    ): self {
        return new self($contentId, $verificationUrl);
    }
}
