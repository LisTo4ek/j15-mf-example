<?php

declare(strict_types=1);

namespace App\Repository\Customer\Query;

use App\Repository\EntityDoctrineMutator;

class CustomerDoctrineMutator extends EntityDoctrineMutator
{
    public function withExternalId(string $externalId): static
    {
        $this->qb->andWhere(\sprintf('%s.externalId = :externalId', $this->rootAlias))
            ->setParameter('externalId', $externalId);

        return $this;
    }
}
