<?php

declare(strict_types=1);

namespace App\Domain\PointsCard\Message;

use App\Entity\Points;
use App\MessageBus\MessageInterface;

final readonly class PointsCardCreateMessage implements MessageInterface
{
    private function __construct(
        public Points $points,
        public string $title,
    ) {
    }

    public static function create(
        Points $points,
        string $title,
    ): self {
        return new self(
            $points,
            $title
        );
    }
}
