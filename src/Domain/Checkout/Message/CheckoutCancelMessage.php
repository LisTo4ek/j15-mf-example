<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Message;

use App\Domain\Checkout\Service\CheckoutStatusService;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\Checkout;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

final readonly class CheckoutCancelMessage implements MessageInterface, LockObjectMessageInterface
{
    private function __construct(
        #[ContainsValidStatus(expectedStatuses: CheckoutStatusService::ALLOW_TO_CANCEL_STATUSES)]
        public Checkout $checkout
    ) {
    }

    public static function create(Checkout $checkout): self
    {
        return new self($checkout);
    }

    public function getLockObject(): Checkout
    {
        return $this->checkout;
    }
}
