<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\Domain\Charge\Dto\FilterDto;
use App\MessageBus\MessageInterface;

final readonly class GetTotalsMessage implements MessageInterface
{
    public function __construct(
        public FilterDto $filter,
    ) {
    }
}
