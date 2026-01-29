<?php

declare(strict_types=1);

namespace App\Domain\ProviderWebhook\Handler;

use App\Domain\ProviderWebhook\Message\ProviderWebhookMessage;
use App\Domain\ProviderWebhook\Service\NotificationProcessor;
use App\Domain\ProviderWebhook\Service\ProviderWebhookServiceInterface;
use App\Entity\Enum\Provider;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ProviderWebhookHandler
{
    /** @param array<ProviderWebhookServiceInterface> $services */
    public function __construct(
        private iterable $services,
        private NotificationProcessor $notificationProcessor,
        private ExceptionLogger $exceptionLogger,
    ) {
    }

    public function __invoke(ProviderWebhookMessage $message): void
    {
        $provider = $message->provider;
        $request = $message->request;

        $handler = $this->getProviderService($provider);
        if (!$handler) {
            return;
        }

        try {
            $dto = $handler->process($request);
            if ($dto) {
                $this->notificationProcessor->process($provider, $dto, true);
            }
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);
        }
    }

    private function getProviderService(Provider $provider): ?ProviderWebhookServiceInterface
    {
        foreach ($this->services as $handler) {
            if ($handler->hasSupport($provider)) {
                return $handler;
            }
        }

        return null;
    }
}
