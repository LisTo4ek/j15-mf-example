<?php

declare(strict_types=1);

namespace App\Repository\Checkout;

use App\Entity\Checkout;
use App\Repository\Checkout\Query\CheckoutDoctrineMutator;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use Doctrine\DBAL\LockMode;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Checkout|null   find(mixed $id, LockMode|int|null $lockMode = null, int|null $lockVersion = null)
 * @method Checkout|null   fetchOne(MutatorInterface $filter)
 * @method array<Checkout> fetch(MutatorInterface $filter)
 */
class CheckoutRepository extends EntityRepository
{
    private const string ALIAS = 'c';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Checkout::class);
    }

    public function buildMutator(): CheckoutDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new CheckoutDoctrineMutator($qb, self::ALIAS);
    }
}
