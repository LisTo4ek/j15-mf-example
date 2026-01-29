<?php

declare(strict_types=1);

namespace App\Admin\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

final class ResponseListener
{
    #[AsEventListener(event: ResponseEvent::class, priority: -90)]
    public function onKernelResponse(ResponseEvent $event): void
    {
        $request = $event->getRequest();
        $password = $request->request->all()['_password'] ?? null;
        if (!\is_string($password)) {
            $request->request->set('_password', '');
        }
    }
}
