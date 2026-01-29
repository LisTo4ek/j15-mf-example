<?php

declare(strict_types=1);

namespace App\Domain\IdempotencyKey\Processor\Event;

use App\Entity\IdempotencyKey;
use App\MessageBus\EventInterface;
use App\MessageBus\MessageInterface;

final readonly class IdempotencyKeyCreateEvent implements MessageInterface, EventInterface
{
    private function __construct(
        public string $id,
    ) {
    }

    public static function create(IdempotencyKey $idempotencyKey): self
    {
        return new self($idempotencyKey->getId()->toRfc4122());
    }
}
