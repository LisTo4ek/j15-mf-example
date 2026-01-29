<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

final readonly class SegmentDto
{
    public function __construct(
        public \DateTimeImmutable $departureAt,
        public string $origin,
        public string $destination,
    ) {
    }
}
