<?php

declare(strict_types=1);

namespace App\Api\Request\Resource;

use App\Api\Validation\ContainsValidEnumValue;
use App\Domain\Charge\Enum\ChargeListSortByEnum;

class ApiChargeSorting
{
    protected ?int $sortDir = null;

    #[ContainsValidEnumValue(ChargeListSortByEnum::class)]
    protected ?string $sortBy = null;

    public function getSortDir(): ?int
    {
        return $this->sortDir;
    }

    public function getSortBy(): ?string
    {
        return $this->sortBy;
    }
}
