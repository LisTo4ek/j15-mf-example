<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Processor\Event;

use App\Entity\Checkout;
use App\MessageBus\EventInterface;
use App\MessageBus\MessageInterface;

abstract class CheckoutEvent implements MessageInterface, EventInterface
{
    final private function __construct(
        public readonly string $id
    ) {
    }

    public static function create(Checkout $checkout): self
    {
        return new static($checkout->getId()->toRfc4122());
    }
}
