<?php

declare(strict_types=1);

namespace App\Repository\Paginator;

use Doctrine\ORM\Query;
use Doctrine\ORM\Tools\Pagination\Paginator;

class DoctrinePaginator implements PaginatorInterface
{
    /**
     * @var Paginator<object>
     */
    private Paginator $doctrinePaginator;

    public function __construct(
        Query $query,
        private readonly int $offset,
        private readonly ?int $limit
    ) {
        $this->doctrinePaginator = new Paginator($query);
    }

    public function getIterator(): \Traversable
    {
        return $this->doctrinePaginator->getIterator();
    }

    public function count(): int
    {
        return $this->doctrinePaginator->count();
    }

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function getOffset(): int
    {
        return $this->offset;
    }
}
