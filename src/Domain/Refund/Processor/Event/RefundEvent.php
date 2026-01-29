<?php

declare(strict_types=1);

namespace App\Domain\Refund\Processor\Event;

use App\Entity\Refund;
use App\MessageBus\EventInterface;
use App\MessageBus\MessageInterface;

abstract class RefundEvent implements MessageInterface, EventInterface
{
    final private function __construct(
        public readonly string $id,
    ) {
    }

    public static function create(Refund $refund): static
    {
        return new static($refund->getId()->toRfc4122());
    }
}
