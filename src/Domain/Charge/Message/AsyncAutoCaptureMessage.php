<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\MessageBus\AsyncMessageInterface;

readonly class AsyncAutoCaptureMessage implements AsyncMessageInterface
{
    public function __construct(
        public int $chargeId,
    ) {
    }
}
