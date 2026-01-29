<?php

declare(strict_types=1);

namespace App\Domain\Customer\Processor\Event;

use App\Entity\Customer;
use App\MessageBus\EventInterface;
use App\MessageBus\MessageInterface;

abstract class CustomerEvent implements MessageInterface, EventInterface
{
    final private function __construct(
        public readonly int $id
    ) {
    }

    public static function create(Customer $customer): self
    {
        return new static($customer->getId());
    }
}
