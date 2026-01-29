<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Service\ProviderNotificationServiceInterface;
use App\Entity\Enum\Provider;
use Psr\Http\Message\RequestInterface;

class StripeNotificationService implements ProviderNotificationServiceInterface
{
    public function hasSupport(Provider $provider): bool
    {
        return $provider === Provider::STRIPE;
    }

    public function process(RequestInterface $request): ?ProviderWebhookDto
    {
        \parse_str($request->getUri()->getQuery(), $params);

        if (!$this->validateRequest($params)) {
            return null;
        }

        return ProviderWebhookDto::create(
            externalId: $params['payment_intent']
        );
    }

    /**
     * @param array<string, mixed> $params
     */
    private function validateRequest(array $params): bool
    {
        return isset($params['payment_intent']);
    }
}
