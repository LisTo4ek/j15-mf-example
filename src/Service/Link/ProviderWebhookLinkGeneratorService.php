<?php

declare(strict_types=1);

namespace App\Service\Link;

use App\Entity\Enum\Provider;
use App\Webhook\Route\WebhookRoute;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RouterInterface;

class ProviderWebhookLinkGeneratorService
{
    public function __construct(
        private readonly RouterInterface $router
    ) {
    }

    public function generate(
        Provider $provider
    ): string {
        return $this->router->generate(
            WebhookRoute::PROVIDER_EVENT,
            ['provider' => $provider->value],
            UrlGeneratorInterface::ABSOLUTE_URL
        );
    }
}
