<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

use App\Entity\Enum\TripStatus;

final readonly class CheckTripStatusDto
{
    private function __construct(
        public string $tripId,
        public ?TripStatus $status,
    ) {
    }

    public static function create(
        string $tripId,
        ?TripStatus $status,
    ): self {
        return new self($tripId, $status);
    }
}
