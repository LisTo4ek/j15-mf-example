<?php

declare(strict_types=1);

namespace App\Repository\Transaction\Query;

use App\Entity\Enum\Provider;
use App\Repository\EntityDoctrineMutator;

class TransactionDoctrineMutator extends EntityDoctrineMutator
{
    public function withProviderRefId(string $refId): static
    {
        $this->qb->andWhere(\sprintf('%s.providerRefId = :providerRefId', $this->rootAlias))
            ->setParameter('providerRefId', $refId);

        return $this;
    }

    public function withProvider(Provider $provider): static
    {
        $this->qb->andWhere(\sprintf('%s.provider = :provider', $this->rootAlias))
            ->setParameter('provider', $provider);

        return $this;
    }
}
