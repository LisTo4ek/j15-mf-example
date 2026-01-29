<?php

declare(strict_types=1);

namespace App\Provider\Amex\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Exception\BadProviderWebhookException;
use App\Domain\ProviderWebhook\Service\ProviderWebhookServiceInterface;
use App\Entity\Enum\Provider;
use App\Provider\Amex\Builder\AmexWebhookNotificationBuilder;
use App\Provider\Amex\Response\AmexPaymentResponse;
use Psr\Http\Message\RequestInterface;

class AmexWebhookService implements ProviderWebhookServiceInterface
{
    public function __construct(
        private readonly AmexWebhookNotificationBuilder $builder,
    ) {
    }

    public function hasSupport(Provider $provider): bool
    {
        return $provider === Provider::AMEX;
    }

    /**
     * @throws BadProviderWebhookException
     */
    public function process(RequestInterface $request): ?ProviderWebhookDto
    {
        try {
            /** @var AmexPaymentResponse|null $response */
            $response = $this->builder->build($request);
        } catch (\Throwable $e) {
            throw new BadProviderWebhookException($e->getMessage());
        }

        return $response
            ? ProviderWebhookDto::create(
                externalId: $response->getTransaction()->getId()
            )
            : null;
    }
}
