<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\Entity\CheckoutCharge;
use App\MessageBus\AsyncMessageInterface;
use App\MessageBus\LockIdMessageInterface;

readonly class AsyncCheckStatusMessage implements AsyncMessageInterface, LockIdMessageInterface
{
    final private function __construct(
        public int $chargeId,
        public bool $force,
    ) {
    }

    public static function create(int $chargeId, bool $force): static
    {
        return new static($chargeId, $force);
    }

    public function getLockObjectId(): int|string
    {
        return $this->chargeId;
    }

    public function getLockObjectClass(): string
    {
        return CheckoutCharge::class;
    }
}
