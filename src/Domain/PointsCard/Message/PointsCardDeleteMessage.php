<?php

declare(strict_types=1);

namespace App\Domain\PointsCard\Message;

use App\Entity\PointsCard;
use App\MessageBus\MessageInterface;

final readonly class PointsCardDeleteMessage implements MessageInterface
{
    private function __construct(
        public PointsCard $pointsCard,
    ) {
    }

    public static function create(
        PointsCard $pointsCard,
    ): self {
        return new self(
            $pointsCard,
        );
    }
}
