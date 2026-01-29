<?php

declare(strict_types=1);

namespace App\Repository\Points;

use App\Entity\Points;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use App\Repository\Points\Query\PointsDoctrineMutator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Points|null   find(array $criteria, ?array $orderBy = null)
 * @method Points|null   findOneBy(array $criteria, ?array $orderBy = null)
 * @method Points|null   fetchOne(MutatorInterface $filter)
 * @method array<Points> fetch(MutatorInterface $filter)
 */
class PointsRepository extends EntityRepository
{
    private const ALIAS = 'p';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Points::class);
    }

    public function buildMutator(): PointsDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new PointsDoctrineMutator($qb, self::ALIAS);
    }

    public function findActive(string $id): ?Points
    {
        $mutator = $this->buildMutator()->withTypes($id)->withActive();

        return $this->fetchOne($mutator);
    }
}
