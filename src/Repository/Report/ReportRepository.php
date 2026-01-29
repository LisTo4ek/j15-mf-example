<?php

declare(strict_types=1);

namespace App\Repository\Report;

use App\Entity\Report;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use App\Repository\Report\Query\ReportDoctrineMutator;
use Doctrine\DBAL\LockMode;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Report|null find(mixed $id, LockMode|int|null $lockMode = null, int|null $lockVersion = null)
 * @method Report|null findOneBy(array $criteria, ?array $orderBy = null)
 * @method Report|null fetchOne(MutatorInterface $filter)
 * @method array<Report> fetch(MutatorInterface $filter)
 */
class ReportRepository extends EntityRepository
{
    private const string ALIAS = 'rp';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Report::class);
    }

    public function buildMutator(): ReportDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new ReportDoctrineMutator($qb, self::ALIAS);
    }

    public function findOneByCode(string $code): ?Report
    {
        $mutator = $this->buildMutator()
            ->withCode($code);

        return $this->fetchOne($mutator);
    }
}
