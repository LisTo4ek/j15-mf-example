<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Processor;

use App\Domain\Checkout\Processor\Event\CheckoutCreatedEvent;
use App\Domain\Checkout\Processor\Event\CheckoutUpdatedEvent;
use App\Domain\Common\Processor\AbstractProcessor;
use App\Entity\Checkout;
use App\Entity\Enum\TripStatus;
use Symfony\Component\Messenger\Exception\ExceptionInterface;

class CheckoutProcessor extends AbstractProcessor
{
    /**
     * @throws ExceptionInterface
     */
    public function create(Checkout $checkout): void
    {
        $this->manager->persist($checkout);
        $this->manager->flush();

        $this->bus->dispatch(
            CheckoutCreatedEvent::create($checkout)
        );
    }

    /**
     * @throws ExceptionInterface
     */
    public function update(Checkout $checkout): void
    {
        $this->manager->flush();

        $this->bus->dispatch(
            CheckoutUpdatedEvent::create($checkout)
        );
    }

    public function updateTripStatus(Checkout $checkout, ?TripStatus $tripStatus): void
    {
        $checkout->setTripStatus($tripStatus);
        $checkout->setTripStatusUpdatedAtNow();

        $this->manager->flush();
    }
}
