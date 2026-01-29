<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\MessageBus\AsyncMessageInterface;

readonly class AsyncCheckTripStatusMessage implements AsyncMessageInterface
{
    public function __construct(
        public string $checkoutId,
    ) {
    }
}
