<?php

declare(strict_types=1);

namespace App\Domain\Points\Processor;

use App\Domain\Common\Processor\AbstractProcessor;
use App\Entity\Points;

class PointsProcessor extends AbstractProcessor
{
    public function create(Points $points): void
    {
        $this->manager->persist($points);
        $this->manager->flush();
    }

    public function update(Points $points): void
    {
        $this->manager->persist($points);
        $this->manager->flush();
    }
}
