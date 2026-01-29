<?php

declare(strict_types=1);

namespace App\Repository\ProviderAccount;

use App\Entity\Enum\Provider;
use App\Entity\ProviderAccount;
use App\Repository\EntityRepository;
use App\Repository\ProviderAccount\Query\ProviderAccountDoctrineMutator;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

class ProviderAccountRepository extends EntityRepository
{
    private const ALIAS = 'pa';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProviderAccount::class);
    }

    public function buildMutator(): ProviderAccountDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new ProviderAccountDoctrineMutator($qb, self::ALIAS);
    }

    public function getByProviderAndAccount(Provider $provider, string $account): ?ProviderAccount
    {
        $mutator = $this->buildMutator()
            ->withProvider($provider)
            ->withAccount($account)
            ->onlyActive();

        try {
            /** @var ProviderAccount|null $result */
            $result = $this->fetchOne($mutator);
        } catch (NonUniqueResultException) {
            return null;
        }

        return $result;
    }
}
