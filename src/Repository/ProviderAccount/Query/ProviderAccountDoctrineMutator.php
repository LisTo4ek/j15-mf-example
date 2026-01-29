<?php

declare(strict_types=1);

namespace App\Repository\ProviderAccount\Query;

use App\Entity\Enum\Provider;
use App\Repository\EntityDoctrineMutator;

class ProviderAccountDoctrineMutator extends EntityDoctrineMutator
{
    public function withProvider(Provider $provider): static
    {
        $this->qb->andWhere("{$this->rootAlias}.provider = :provider")
            ->setParameter('provider', $provider);

        return $this;
    }

    public function withAccount(string $account): static
    {
        $this->qb->andWhere("{$this->rootAlias}.account = :account")
            ->setParameter('account', $account);

        return $this;
    }

    public function onlyActive(): static
    {
        $this->qb->andWhere("{$this->rootAlias}.active = :active")
            ->setParameter('active', true);

        return $this;
    }
}
