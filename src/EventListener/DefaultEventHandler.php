<?php

declare(strict_types=1);

namespace App\EventListener;

use App\MessageBus\EventInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

final readonly class DefaultEventHandler
{
    #[AsMessageHandler(priority: -999)]
    public function onEvent(EventInterface $event): void
    {
        // do nothing.
    }
}
