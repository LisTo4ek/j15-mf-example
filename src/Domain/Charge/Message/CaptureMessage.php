<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\Domain\Validation\ContainsValidAmountToBeCaptured;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;
use Symfony\Component\Validator\Constraints\Positive;

readonly class CaptureMessage implements MessageInterface, LockObjectMessageInterface
{
    final private function __construct(
        #[ContainsValidStatus(expectedStatuses: [CheckoutChargeStatus::AUTHORIZED])]
        public CheckoutCharge $charge,
        #[Positive]
        #[ContainsValidAmountToBeCaptured]
        public ?float $amount,
    ) {
    }

    public static function create(
        CheckoutCharge $charge,
        ?float $amount = null,
    ): static {
        return new static($charge, $amount);
    }

    public function getLockObject(): CheckoutCharge
    {
        return $this->charge;
    }
}
