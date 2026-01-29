<?php

declare(strict_types=1);

namespace App\Domain\Charge\Processor;

use App\Domain\Charge\Processor\Event\ChargeUpdatedEvent;
use App\Domain\Common\Processor\AbstractProcessor;
use App\Entity\CheckoutCharge;

class ChargeProcessor extends AbstractProcessor
{
    public function update(CheckoutCharge $charge): void
    {
        $charge->setUpdatedAt(new \DateTimeImmutable());
        $this->manager->flush();
        $this->bus->dispatch(ChargeUpdatedEvent::create($charge));
    }
}
