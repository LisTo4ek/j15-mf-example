<?php

declare(strict_types=1);

namespace App\Repository\Transaction;

use App\Entity\Transaction;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use App\Repository\Transaction\Query\TransactionDoctrineMutator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Transaction|null   fetchOne(MutatorInterface $filter)
 * @method array<Transaction> fetch(MutatorInterface $filter)
 */
class TransactionRepository extends EntityRepository
{
    private const ALIAS = 'tr';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Transaction::class);
    }

    public function buildMutator(): TransactionDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new TransactionDoctrineMutator($qb, self::ALIAS);
    }
}
