<?php

declare(strict_types=1);

namespace App\Repository\CheckoutPayment;

use App\Entity\CheckoutPayment;
use App\Repository\CheckoutPayment\Query\CheckoutPaymentDoctrineMutator;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method CheckoutPayment|null   fetchOne(MutatorInterface $filter)
 * @method array<CheckoutPayment> fetch(MutatorInterface $filter)
 */
class CheckoutPaymentRepository extends EntityRepository
{
    private const ALIAS = 'cp';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CheckoutPayment::class);
    }

    public function buildMutator(): CheckoutPaymentDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new CheckoutPaymentDoctrineMutator($qb, self::ALIAS);
    }
}
