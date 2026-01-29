<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

final readonly class AffirmDetailsDto
{
    public function __construct(
        public string $orderId,
        public string $affirmCheckoutId,
    ) {
    }
}
