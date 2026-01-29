<?php

declare(strict_types=1);

namespace App\Domain\PointsCard\Message;

use App\Entity\PointsCard;
use App\MessageBus\MessageInterface;

final readonly class PointsCardUpdateMessage implements MessageInterface
{
    private function __construct(
        public PointsCard $pointsCard,
        public string $title,
    ) {
    }

    public static function create(
        PointsCard $pointsCard,
        string $title,
    ): self {
        return new self(
            $pointsCard,
            $title
        );
    }
}
