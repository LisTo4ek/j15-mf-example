<?php

declare(strict_types=1);

namespace App\Domain\PointsCard\Service;

use App\Entity\Points;
use App\Entity\PointsCard;
use App\Repository\PointsCard\PointsCardRepository;

final readonly class PointsCardDuplicateService
{
    public function __construct(
        private PointsCardRepository $repository,
    ) {
    }

    public function findDuplicate(Points $points, string $title): ?PointsCard
    {
        $mutator = $this->repository->buildMutator()
            ->withPoints($points)
            ->withTitle($title);

        return $this->repository->fetchOne($mutator);
    }
}
