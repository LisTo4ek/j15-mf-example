<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service;

use App\Domain\Checkout\Processor\Event\CheckoutEvent;
use App\Domain\Checkout\Processor\Event\CheckoutNotificationEvent;
use App\Entity\Checkout;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\DispatchAfterCurrentBusStamp;

class CheckoutNotificationService
{
    /**
     * @var array<string, CheckoutEvent>
     */
    private array $notifications = [];

    public function __construct(
        private readonly MessageBusInterface $bus,
        private readonly ExceptionLogger $logger,
    ) {
    }

    public function notify(Checkout $checkout): void
    {
        $id = $checkout->getId()->toRfc4122();

        if (isset($this->notifications[$id]) || $checkout->getCharges()->isEmpty()) {
            return;
        }

        $this->notifications[$id] = CheckoutNotificationEvent::create($checkout);

        try {
            $this->bus->dispatch(
                (new Envelope($this->notifications[$id]))
                    ->with(new DispatchAfterCurrentBusStamp())
            );
        } catch (\Throwable $e) {
            unset($this->notifications[$id]);
            $this->logger->error($e);
        }
    }
}
