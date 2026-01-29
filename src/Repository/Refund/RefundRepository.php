<?php

declare(strict_types=1);

namespace App\Repository\Refund;

use App\Entity\Refund;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use App\Repository\Refund\Query\RefundDoctrineMutator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Refund|null   fetchOne(MutatorInterface $filter)
 * @method array<Refund> fetch(MutatorInterface $filter)
 */
class RefundRepository extends EntityRepository
{
    private const ALIAS = 'rf';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Refund::class);
    }

    public function buildMutator(): RefundDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new RefundDoctrineMutator($qb, self::ALIAS);
    }
}
