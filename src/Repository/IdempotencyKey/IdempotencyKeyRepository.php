<?php

declare(strict_types=1);

namespace App\Repository\IdempotencyKey;

use App\Entity\IdempotencyKey;
use App\Repository\EntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @method IdempotencyKey|null find($id, $lockMode = null, $lockVersion = null) */
/** @method array<IdempotencyKey> findAll($id, $lockMode = null, $lockVersion = null) */
/** @method array<IdempotencyKey> findBy(array $criteria, ?array $orderBy = null, $limit = null, $offset = null) */
/** @method IdempotencyKey|null findOneBy(array $criteria, ?array $orderBy = null) */
class IdempotencyKeyRepository extends EntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IdempotencyKey::class);
    }
}
