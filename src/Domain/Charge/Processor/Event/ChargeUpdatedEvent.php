<?php

declare(strict_types=1);

namespace App\Domain\Charge\Processor\Event;

use App\Entity\CheckoutCharge;
use App\MessageBus\EventInterface;
use App\MessageBus\MessageInterface;

final readonly class ChargeUpdatedEvent implements MessageInterface, EventInterface
{
    private function __construct(
        public int $id,
        public string $checkoutId,
        /** @deprecated */
        public bool $changed = false,
    ) {
    }

    public static function create(
        CheckoutCharge $charge,
    ): self {
        return new self($charge->getId(), $charge->getCheckout()->getId()->toRfc4122());
    }
}
