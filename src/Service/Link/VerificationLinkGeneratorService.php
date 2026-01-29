<?php

declare(strict_types=1);

namespace App\Service\Link;

use App\Webhook\Route\WebhookRoute;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RouterInterface;

class VerificationLinkGeneratorService
{
    public function __construct(
        private readonly RouterInterface $router,
        private readonly bool $forceHttps = true,
    ) {
    }

    public function generate(
        string $contentId
    ): string {
        $url = $this->router->generate(
            WebhookRoute::PAYMENT_VERIFY_PAGE,
            ['contentId' => $contentId],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        return $this->forceHttps ? UrlGeneratorHelper::forceHttps($url) : $url;
    }
}
