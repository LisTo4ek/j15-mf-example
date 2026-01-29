<?php

declare(strict_types=1);

namespace App\Provider\ArcPayments\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Service\ProviderNotificationServiceInterface;
use App\Entity\Enum\Provider;
use Psr\Http\Message\RequestInterface;

class ArcPaymentsNotificationService implements ProviderNotificationServiceInterface
{
    public function hasSupport(Provider $provider): bool
    {
        return $provider === Provider::ARC_PAYMENTS;
    }

    public function process(RequestInterface $request): ?ProviderWebhookDto
    {
        \parse_str($request->getBody()->getContents(), $params);

        if (!$this->validateRequest($params)) {
            return null;
        }

        return ProviderWebhookDto::create(
            externalId: $params['transaction_id']
        );
    }

    /**
     * @param array<string, mixed> $params
     */
    private function validateRequest(array $params): bool
    {
        return isset($params['transaction_id']);
    }
}
