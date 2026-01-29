<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Service\ProviderWebhookServiceInterface;
use App\Entity\Enum\Provider;
use Psr\Http\Message\RequestInterface;

class TotalProcessingWebhookService implements ProviderWebhookServiceInterface
{
    public function hasSupport(Provider $provider): bool
    {
        return $provider === Provider::TOTAL_PROCESSING;
    }

    public function process(RequestInterface $request): ?ProviderWebhookDto
    {
        return null;
    }
}
