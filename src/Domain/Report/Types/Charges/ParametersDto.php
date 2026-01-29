<?php

declare(strict_types=1);

namespace App\Domain\Report\Types\Charges;

use App\Domain\Charge\Dto\FilterDto;
use App\Domain\Charge\Dto\SortingDto;
use App\Domain\Report\Dto\ParametersDtoInterface;

final readonly class ParametersDto implements ParametersDtoInterface
{
    public function __construct(
        public FilterDto $filter,
        public SortingDto $sorting,
    ) {
    }
}
