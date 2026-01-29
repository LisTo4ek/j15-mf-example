<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\Entity\CheckoutCharge;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

readonly class CheckStatusMessage implements MessageInterface, LockObjectMessageInterface
{
    final private function __construct(
        public CheckoutCharge $charge,
    ) {
    }

    public static function create(CheckoutCharge $charge): static
    {
        return new static($charge);
    }

    public function getLockObject(): CheckoutCharge
    {
        return $this->charge;
    }
}
