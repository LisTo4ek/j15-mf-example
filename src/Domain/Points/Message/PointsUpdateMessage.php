<?php

declare(strict_types=1);

namespace App\Domain\Points\Message;

use App\Entity\Points;
use App\MessageBus\MessageInterface;

final readonly class PointsUpdateMessage implements MessageInterface
{
    private function __construct(
        public Points $points,
        public ?int $minAmount,
        public ?int $maxAmount,
        public ?float $rate,
        public ?bool $active,
    ) {
    }

    public static function create(
        Points $points,
        ?int $minAmount,
        ?int $maxAmount,
        ?float $rate,
        ?bool $active,
    ): self {
        return new self(
            $points,
            $minAmount,
            $maxAmount,
            $rate,
            $active
        );
    }
}
