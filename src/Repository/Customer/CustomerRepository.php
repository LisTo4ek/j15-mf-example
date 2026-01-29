<?php

declare(strict_types=1);

namespace App\Repository\Customer;

use App\Entity\Customer;
use App\Repository\Customer\Query\CustomerDoctrineMutator;
use App\Repository\EntityRepository;
use App\Repository\MutatorInterface;
use Doctrine\Persistence\ManagerRegistry;

/** @method Customer|null fetchOne(MutatorInterface $filter) */
class CustomerRepository extends EntityRepository
{
    private const ALIAS = 'cu';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Customer::class);
    }

    public function buildMutator(): CustomerDoctrineMutator
    {
        $qb = $this->createQueryBuilder(self::ALIAS);

        return new CustomerDoctrineMutator($qb, self::ALIAS);
    }
}
