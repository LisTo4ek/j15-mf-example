<?php

declare(strict_types=1);

namespace App\Domain\Refund\Message;

use App\Domain\Validation\ContainsValidStatus;
use App\Entity\Enum\RefundStatus;
use App\Entity\Refund;
use App\MessageBus\MessageInterface;

final readonly class RefundApplyMessage implements MessageInterface
{
    private function __construct(
        #[ContainsValidStatus(expectedStatuses: [RefundStatus::CREATED])]
        public Refund $refund
    ) {
    }

    public static function create(
        Refund $refund
    ): self {
        return new self($refund);
    }
}
