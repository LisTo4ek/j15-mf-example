<?php

declare(strict_types=1);

namespace App\Repository\CheckoutCharge;

use App\Entity\CheckoutCharge;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method CheckoutCharge|null   fetchOne(MutatorInterface $filter)
 * @method array<CheckoutCharge> fetch(MutatorInterface $filter)
 */
class CheckoutChargeRepository extends EntityRepository
{
    private const string ALIAS = 'cc';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CheckoutCharge::class);
    }

    public function buildMutator(): CheckoutChargeDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new CheckoutChargeDoctrineMutator($qb, self::ALIAS);
    }
}
