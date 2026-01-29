<?php

declare(strict_types=1);

namespace App\Domain\PointsCard\Processor;

use App\Domain\Common\Processor\AbstractProcessor;
use App\Entity\PointsCard;

class PointsCardProcessor extends AbstractProcessor
{
    public function create(PointsCard $pointsCard): void
    {
        $this->manager->persist($pointsCard);
        $this->manager->flush();
    }

    public function update(): void
    {
        $this->manager->flush();
    }

    public function delete(PointsCard $pointsCard): void
    {
        $this->manager->remove($pointsCard);
        $this->manager->flush();
    }
}
