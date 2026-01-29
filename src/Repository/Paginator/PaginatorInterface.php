<?php

declare(strict_types=1);

namespace App\Repository\Paginator;

/**
 * @extends \IteratorAggregate<int|string, mixed>
 */
interface PaginatorInterface extends \Countable, \IteratorAggregate
{
    public function getLimit(): ?int;

    public function getOffset(): int;
}
