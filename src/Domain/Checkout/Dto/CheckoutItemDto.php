<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

use App\Entity\Enum\CheckoutItemType;

final readonly class CheckoutItemDto
{
    public function __construct(
        public float $amount,
        public bool $amountDiff,
        public CheckoutItemType $type,
        public string $description,
    ) {
    }
}
