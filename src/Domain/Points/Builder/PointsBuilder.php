<?php

declare(strict_types=1);

namespace App\Domain\Points\Builder;

use App\Domain\Points\Message\PointsCreateMessage;
use App\Domain\Points\Message\PointsUpdateMessage;
use App\Entity\Points;

final readonly class PointsBuilder
{
    private function __construct(
        private Points $points,
    ) {
    }

    public static function create(PointsCreateMessage $message): self
    {
        $points = new Points(
            $message->type,
            $message->minAmount,
            $message->maxAmount,
            $message->rate,
            $message->currency,
            $message->active,
        );

        return new self($points);
    }

    public static function update(Points $points, PointsUpdateMessage $message): self
    {
        if ($message->minAmount !== null && $points->getMinAmount() !== $message->minAmount) {
            $points->setMinAmount($message->minAmount);
            $points->updated();
        }

        if ($message->maxAmount !== null && $points->getMaxAmount() !== $message->maxAmount) {
            $points->setMaxAmount($message->maxAmount);
            $points->updated();
        }

        if ($message->rate !== null && $points->getRate() !== $message->rate) {
            $points->setRate($message->rate);
            $points->updated();
        }

        if ($message->active !== null && $points->isActive() !== $message->active) {
            $points->setActive($message->active);
            $points->updated();
        }

        return new self($points);
    }

    public function getResult(): Points
    {
        return $this->points;
    }
}
