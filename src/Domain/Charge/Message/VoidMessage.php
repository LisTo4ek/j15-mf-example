<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\Domain\Validation\ContainsValidStatus;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

readonly class VoidMessage implements MessageInterface, LockObjectMessageInterface
{
    final private function __construct(
        #[ContainsValidStatus(expectedStatuses: [CheckoutChargeStatus::AUTHORIZED])]
        public CheckoutCharge $charge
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
