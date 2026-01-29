<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Message;

use App\Entity\Checkout;
use App\MessageBus\AsyncMessageInterface;
use App\MessageBus\LockIdMessageInterface;

final readonly class AsyncCheckoutCancelMessage implements AsyncMessageInterface, LockIdMessageInterface
{
    private function __construct(
        public string $checkoutId,
    ) {
    }

    public static function create(string $checkoutId): self
    {
        return new self($checkoutId);
    }

    public function getLockObjectId(): string
    {
        return $this->checkoutId;
    }

    public function getLockObjectClass(): string
    {
        return Checkout::class;
    }
}
