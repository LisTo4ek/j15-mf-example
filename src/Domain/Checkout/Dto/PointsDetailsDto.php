<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

use App\Domain\Validation\ContainsValidPointsQuantity;

final readonly class PointsDetailsDto
{
    public function __construct(
        #[ContainsValidPointsQuantity]
        public int $quantity,
        public string $type,
    ) {
    }
}
