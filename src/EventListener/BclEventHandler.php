<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Domain\Checkout\Processor\Event\CheckoutNotificationEvent;
use App\Service\EventService\EventService;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

final readonly class BclEventHandler
{
    public function __construct(
        private EventService $eventService,
        private ExceptionLogger $logger,
    ) {
    }

    #[AsMessageHandler]
    public function onCheckoutNotification(CheckoutNotificationEvent $event): void
    {
        $this->sendApiEvent($event->id);
    }

    private function sendApiEvent(string $checkoutId): void
    {
        try {
            $this->eventService->sendCheckoutUpdatedEvent($checkoutId);
        } catch (\Throwable $e) {
            $this->logger->error($e);
        }
    }
}
