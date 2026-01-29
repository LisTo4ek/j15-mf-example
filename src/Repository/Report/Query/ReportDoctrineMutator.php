<?php

declare(strict_types=1);

namespace App\Repository\Report\Query;

use App\Repository\EntityDoctrineMutator;

class ReportDoctrineMutator extends EntityDoctrineMutator
{
    public function withCode(string $code): self
    {
        $this->qb->andWhere($this->rootAlias . '.code = :code')
            ->setParameter('code', $code);

        return $this;
    }
}
