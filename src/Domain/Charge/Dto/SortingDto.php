<?php

declare(strict_types=1);

namespace App\Domain\Charge\Dto;

use App\Domain\Charge\Enum\ChargeListSortByEnum;

final readonly class SortingDto
{
    public function __construct(
        public ChargeListSortByEnum $sortBy,
        public bool $sortDir,
    ) {
    }
}
