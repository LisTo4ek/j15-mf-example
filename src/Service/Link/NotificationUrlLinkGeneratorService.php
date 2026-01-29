<?php

declare(strict_types=1);

namespace App\Service\Link;

use App\Entity\Enum\Provider;
use App\Webhook\Route\WebhookRoute;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RouterInterface;

class NotificationUrlLinkGeneratorService
{
    public function __construct(
        private readonly RouterInterface $router,
        private readonly bool $forceHttps = true,
    ) {
    }

    public function generate(
        Provider $provider
    ): string {
        $url = $this->router->generate(
            WebhookRoute::PROVIDER_NOTIFICATION,
            ['provider' => $provider->value],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        return $this->forceHttps ? UrlGeneratorHelper::forceHttps($url) : $url;
    }
}
