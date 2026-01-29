<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

final readonly class TripDto
{
    /**
     * @param array<SegmentDto> $segments
     */
    public function __construct(
        public array $segments,
    ) {
    }
}
