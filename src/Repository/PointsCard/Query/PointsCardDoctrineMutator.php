<?php

declare(strict_types=1);

namespace App\Repository\PointsCard\Query;

use App\Entity\Points;
use App\Repository\EntityDoctrineMutator;

class PointsCardDoctrineMutator extends EntityDoctrineMutator
{
    /**
     * @param string|int|array<string|int> $ids
     */
    public function withIds(string|int|array $ids): static
    {
        $this->qb->andWhere($this->rootAlias . '.id IN (:ids)')
            ->setParameter('ids', (array) $ids);

        return $this;
    }

    public function withTitle(string $title): static
    {
        $this->qb->andWhere($this->rootAlias . '.title = :title')
            ->setParameter('title', $title);

        return $this;
    }

    public function withPoints(string|Points $points): static
    {
        $this->qb->andWhere($this->rootAlias . '.points = :points')
            ->setParameter('points', $points);

        return $this;
    }
}
