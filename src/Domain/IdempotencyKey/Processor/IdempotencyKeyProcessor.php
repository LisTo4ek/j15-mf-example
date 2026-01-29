<?php

declare(strict_types=1);

namespace App\Domain\IdempotencyKey\Processor;

use App\Domain\Common\Processor\AbstractProcessor;
use App\Domain\IdempotencyKey\Processor\Event\IdempotencyKeyCreateEvent;
use App\Entity\IdempotencyKey;

class IdempotencyKeyProcessor extends AbstractProcessor
{
    public function create(IdempotencyKey $idempotencyKey): void
    {
        $this->manager->persist($idempotencyKey);
        $this->manager->flush();

        $this->bus->dispatch(
            IdempotencyKeyCreateEvent::create($idempotencyKey)
        );
    }
}
