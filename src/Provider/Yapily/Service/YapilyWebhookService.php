<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Exception\BadProviderWebhookException;
use App\Domain\ProviderWebhook\Service\ProviderWebhookServiceInterface;
use App\Entity\Enum\Provider;
use Psr\Http\Message\RequestInterface;

class YapilyWebhookService implements ProviderWebhookServiceInterface
{
    public function hasSupport(Provider $provider): bool
    {
        return $provider === Provider::YAPILY;
    }

    /**
     * @throws BadProviderWebhookException
     */
    public function process(RequestInterface $request): ?ProviderWebhookDto
    {
        try {
            $json = $request->getBody()->getContents();
            $data = \json_decode($json, true);
        } catch (\Throwable $e) {
            throw new BadProviderWebhookException($e->getMessage());
        }

        $providerTransactionId = $data['eventPayload']['paymentIdempotencyId'] ?? null;

        return $providerTransactionId
            ? ProviderWebhookDto::create(
                transactionId: $providerTransactionId
            )
            : null;
    }
}
