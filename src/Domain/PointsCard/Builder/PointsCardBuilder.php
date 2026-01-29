<?php

declare(strict_types=1);

namespace App\Domain\PointsCard\Builder;

use App\Domain\PointsCard\Message\PointsCardCreateMessage;
use App\Domain\PointsCard\Message\PointsCardUpdateMessage;
use App\Entity\PointsCard;

final readonly class PointsCardBuilder
{
    private function __construct(
        private PointsCard $pointsCard,
    ) {
    }

    public static function create(PointsCardCreateMessage $message): self
    {
        $pointsCard = new PointsCard(
            $message->points,
            $message->title,
        );

        return new self($pointsCard);
    }

    public static function update(PointsCard $pointsCard, PointsCardUpdateMessage $message): self
    {
        if ($message->title !== $pointsCard->getTitle()) {
            $pointsCard->setTitle($message->title);

            $pointsCard->updated();
        }

        return new self($pointsCard);
    }

    public function getResult(): PointsCard
    {
        return $this->pointsCard;
    }
}
