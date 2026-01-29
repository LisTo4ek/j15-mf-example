<?php

declare(strict_types=1);

namespace App\Repository;

use App\Repository\Paginator\DoctrinePaginator;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<object>
 */
abstract class EntityRepository extends ServiceEntityRepository
{
    /**
     * @return array<object>
     */
    public function fetch(MutatorInterface $filter): array
    {
        $query = $filter->render();
        $query->execute();

        return (array) $query->getResult();
    }

    /**
     * @return array<string|int|mixed>
     */
    public function fetchColumn(MutatorInterface $filter): array
    {
        $query = $filter->render();
        $query->execute();

        return $query->getSingleColumnResult();
    }

    public function fetchOne(MutatorInterface $filter): ?object
    {
        $query = $filter->render();
        $query->execute();

        return $query->getOneOrNullResult();
    }

    public function fetchGenerator(MutatorInterface $filter): \Generator
    {
        $query = $filter->render();

        foreach ($query->toIterable() as $entity) {
            yield $entity;
        }
    }

    public function paginate(EntityDoctrineMutator $filter, int $offset, ?int $limit): DoctrinePaginator
    {
        $filter->paginate($offset, $limit);

        $query = $filter->render();

        return new DoctrinePaginator($query, $offset, $limit);
    }
}
