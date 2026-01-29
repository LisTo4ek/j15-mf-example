<?php

declare(strict_types=1);

namespace App\Provider\Amex\Builder;

use App\Provider\Amex\AmexConfig;
use App\Provider\Amex\Response\AmexPaymentResponse;
use App\Provider\Amex\Response\WebhookNotificationResponse;
use App\Provider\Common\Builder\ResponseBuilder;
use App\Provider\Common\Exception\ProviderException;
use Psr\Http\Message\RequestInterface;

final readonly class AmexWebhookNotificationBuilder
{
    public function __construct(
        private AmexConfig $config,
        private ResponseBuilder $builder,
    ) {
    }

    public function build(RequestInterface $request): ?AmexPaymentResponse
    {
        $secret = $request->getHeader('x-notification-secret')[0] ?? null;

        if (!$secret || empty($this->config->notificationSecret) || $secret !== $this->config->notificationSecret) {
            return null;
        }
        try {
            /** @var AmexPaymentResponse $result */
            $result = $this->builder->build(
                $request->getBody()->getContents(),
                WebhookNotificationResponse::class,
            );
        } catch (ProviderException) {
            return null;
        }

        return $result;
    }
}
