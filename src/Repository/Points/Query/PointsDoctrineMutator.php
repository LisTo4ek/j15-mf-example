<?php

declare(strict_types=1);

namespace App\Repository\Points\Query;

use App\Repository\EntityDoctrineMutator;

class PointsDoctrineMutator extends EntityDoctrineMutator
{
    /**
     * @param string|array<string> $types
     */
    public function withTypes(string|array $types): static
    {
        if (!\is_array($types)) {
            $types = [$types];
        }

        $this->qb->andWhere(\sprintf('%s.type IN (:types)', $this->rootAlias))
            ->setParameter('types', $types);

        return $this;
    }

    public function withActive(bool $value = true): static
    {
        $this->qb->andWhere(\sprintf('%s.active = :active', $this->rootAlias))
            ->setParameter('active', $value);

        return $this;
    }
}
