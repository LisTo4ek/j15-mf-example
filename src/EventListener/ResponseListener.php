<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Service\Log\ApiLogger;
use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

#[AsEventListener(event: KernelEvents::RESPONSE)]
final readonly class ResponseListener
{
    private const array EXCLUDED_URI = [
        '/health-check',
        '/admin',
    ];

    public function __construct(
        private ApiLogger $logger
    ) {
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $uri = $request->getPathInfo();

        foreach (self::EXCLUDED_URI as $excluded) {
            if (\str_starts_with($uri, $excluded)) {
                return;
            }
        }

        $logRequest = new LogRequest(
            $request->getMethod(),
            $uri,
            $request->headers->all(),
            /* @phpstan-ignore-next-line */
            (string) $request->getContent() ?: ''
        );

        $response = $event->getResponse();
        $logResponse = new LogResponse(
            $logRequest,
            $response->getStatusCode(),
            $response->headers->all(),
            (string) $response->getContent() ?: ''
        );

        $this->logger->log($logRequest, $logResponse);
    }
}
