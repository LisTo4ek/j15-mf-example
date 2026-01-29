<?php

declare(strict_types=1);

namespace App\Repository;

use Doctrine\ORM\Query;

interface MutatorInterface
{
    public function count(): static;

    public function render(): Query;

    public function resetPaginate(): static;
}
