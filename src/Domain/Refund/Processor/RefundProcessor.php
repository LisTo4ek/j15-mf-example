<?php

declare(strict_types=1);

namespace App\Domain\Refund\Processor;

use App\Domain\Common\Processor\AbstractProcessor;
use App\Domain\Refund\Processor\Event\RefundCreatedEvent;
use App\Domain\Refund\Processor\Event\RefundUpdatedEvent;
use App\Entity\Refund;

class RefundProcessor extends AbstractProcessor
{
    public function create(Refund $refund): void
    {
        $this->manager->persist($refund);
        $this->manager->flush();

        $this->bus->dispatch(
            RefundCreatedEvent::create($refund)
        );
    }

    public function update(Refund $refund): void
    {
        $this->manager->flush();
        $this->bus->dispatch(RefundUpdatedEvent::create($refund));
    }
}
