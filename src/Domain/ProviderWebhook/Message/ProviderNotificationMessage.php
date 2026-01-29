<?php

declare(strict_types=1);

namespace App\Domain\ProviderWebhook\Message;

use App\Entity\Enum\Provider;
use App\MessageBus\MessageInterface;
use Psr\Http\Message\RequestInterface;

final readonly class ProviderNotificationMessage implements MessageInterface
{
    private function __construct(
        public Provider $provider,
        public RequestInterface $request
    ) {
    }

    public static function create(
        Provider $provider,
        RequestInterface $request
    ): self {
        return new self(
            $provider,
            $request
        );
    }
}
