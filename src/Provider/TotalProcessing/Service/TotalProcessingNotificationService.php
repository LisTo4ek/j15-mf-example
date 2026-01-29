<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Service\ProviderNotificationServiceInterface;
use App\Entity\Enum\Provider;
use Psr\Http\Message\RequestInterface;

class TotalProcessingNotificationService implements ProviderNotificationServiceInterface
{
    public function hasSupport(Provider $provider): bool
    {
        return $provider === Provider::TOTAL_PROCESSING;
    }

    public function process(RequestInterface $request): ?ProviderWebhookDto
    {
        \parse_str($request->getUri()->getQuery(), $params);

        if (!$this->validateRequest($params)) {
            return null;
        }

        return ProviderWebhookDto::create(
            externalId: $params['id']
        );
    }

    /**
     * @param array<string, mixed> $params
     */
    private function validateRequest(array $params): bool
    {
        return isset($params['id']);
    }
}
