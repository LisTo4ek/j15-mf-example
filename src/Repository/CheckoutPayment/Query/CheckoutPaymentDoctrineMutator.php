<?php

declare(strict_types=1);

namespace App\Repository\CheckoutPayment\Query;

use App\Repository\EntityDoctrineMutator;

class CheckoutPaymentDoctrineMutator extends EntityDoctrineMutator
{
    public function withToken(string $token): static
    {
        $this->qb->andWhere(\sprintf('%s.token = :token', $this->rootAlias))
            ->setParameter('token', $token);

        return $this;
    }
}
