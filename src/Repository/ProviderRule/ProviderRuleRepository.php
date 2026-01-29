<?php

declare(strict_types=1);

namespace App\Repository\ProviderRule;

use App\Entity\ProviderRule;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use App\Repository\ProviderRule\Query\ProviderRuleDoctrineMutator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method ProviderRule|null   find(array $criteria, ?array $orderBy = null)
 * @method ProviderRule|null   findOneBy(array $criteria, ?array $orderBy = null)
 * @method ProviderRule|null   fetchOne(MutatorInterface $filter)
 * @method array<ProviderRule> fetch(MutatorInterface $filter)
 */
class ProviderRuleRepository extends EntityRepository
{
    private const string ALIAS = 'pr';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProviderRule::class);
    }

    public function buildMutator(): ProviderRuleDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new ProviderRuleDoctrineMutator($qb, self::ALIAS);
    }
}
