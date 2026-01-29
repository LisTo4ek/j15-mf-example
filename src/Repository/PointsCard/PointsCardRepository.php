<?php

declare(strict_types=1);

namespace App\Repository\PointsCard;

use App\Entity\Points;
use App\Entity\PointsCard;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use App\Repository\PointsCard\Query\PointsCardDoctrineMutator;
use Doctrine\DBAL\LockMode;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method PointsCard|null   find(mixed $id, LockMode|int|null $lockMode = null, int|null $lockVersion = null)
 * @method PointsCard|null   findOneBy(array $criteria, ?array $orderBy = null)
 * @method PointsCard|null   fetchOne(MutatorInterface $filter)
 * @method array<PointsCard> fetch(MutatorInterface $filter)
 */
class PointsCardRepository extends EntityRepository
{
    private const string ALIAS = 'pc';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PointsCard::class);
    }

    public function buildMutator(): PointsCardDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new PointsCardDoctrineMutator($qb, self::ALIAS);
    }

    public function findByIdAndPointsType(string|int $id, string|Points $type): ?PointsCard
    {
        $mutator = $this->buildMutator()->withIds($id)->withPoints($type);

        return $this->fetchOne($mutator);
    }
}
