<?php

declare(strict_types=1);

namespace App\Domain\ProviderWebhook\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Entity\Enum\Provider;
use Psr\Http\Message\RequestInterface;

interface ProviderNotificationServiceInterface
{
    public function hasSupport(Provider $provider): bool;

    public function process(RequestInterface $request): ?ProviderWebhookDto;
}
