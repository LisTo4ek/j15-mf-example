<?php

declare(strict_types=1);

namespace App\Repository;

use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;

abstract class EntityDoctrineMutator implements MutatorInterface
{
    protected const string ASC = 'ASC';
    protected const string DESC = 'DESC';

    public function __construct(
        protected readonly QueryBuilder $qb,
        protected readonly string $rootAlias
    ) {
    }

    public function render(): Query
    {
        return $this->qb->getQuery();
    }

    public function paginate(int $offset, ?int $limit): static
    {
        $this->qb->setFirstResult($offset);
        $this->qb->setMaxResults($limit);

        return $this;
    }

    public function resetPaginate(): static
    {
        $this->qb->setFirstResult(null);
        $this->qb->setMaxResults(null);

        return $this;
    }

    public function count(): static
    {
        $this->qb->select(\sprintf('COUNT(%s.id)', $this->rootAlias));

        return $this;
    }

    public function select(string $field): static
    {
        $this->qb->select($this->alias($field));

        return $this;
    }

    public function orderBy(string $sortField, bool $desc = false): static
    {
        $this->qb->orderBy($this->alias($sortField), $desc ? self::DESC : self::ASC);

        return $this;
    }

    public function offset(int $offset): static
    {
        $this->qb->setFirstResult($offset);

        return $this;
    }

    public function limit(int $limit): static
    {
        $this->qb->setMaxResults($limit);

        return $this;
    }

    protected function alias(string $name, ?string $alias = null): string
    {
        return \sprintf('%s.%s', $alias ?? $this->rootAlias, $name);
    }
}
