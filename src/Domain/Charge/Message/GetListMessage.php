<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\Domain\Charge\Dto\FilterDto;
use App\Domain\Charge\Enum\ChargeListSortByEnum;
use App\MessageBus\MessageInterface;

final readonly class GetListMessage implements MessageInterface
{
    public function __construct(
        public FilterDto $filter,
        public int $offset,
        public int $limit,
        public ChargeListSortByEnum $sortBy,
        public bool $sortDir,
    ) {
    }
}
