<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Service\ProviderNotificationServiceInterface;
use App\Entity\Enum\ObjectType;
use App\Entity\Enum\Provider;
use Psr\Http\Message\RequestInterface;

class YapilyNotificationService implements ProviderNotificationServiceInterface
{
    public function hasSupport(Provider $provider): bool
    {
        return $provider === Provider::YAPILY;
    }

    public function process(RequestInterface $request): ?ProviderWebhookDto
    {
        \parse_str($request->getUri()->getQuery(), $params);

        if (!$this->validateRequest($params)) {
            return null;
        }

        $error = $params['error'] ?? $params['error-code'] ?? $params['error_code'] ?? null;
        $isCancelledByUser = $error === 'cancelled_by_user';

        return ProviderWebhookDto::create(
            externalId: $params['paymentRequestId'],
            objectType: ObjectType::TRANSACTION,
            cancelledByUser: $isCancelledByUser,
        );
    }

    /**
     * @param array<string, mixed> $params
     */
    private function validateRequest(array $params): bool
    {
        return isset($params['paymentRequestId']);
    }
}
