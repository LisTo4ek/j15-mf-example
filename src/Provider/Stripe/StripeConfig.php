<?php

declare(strict_types=1);

namespace App\Provider\Stripe;

use App\Provider\ProviderConfig;
use JMS\Serializer\Annotation as JMS;

class StripeConfig extends ProviderConfig
{
    public function __construct(
        #[JMS\Exclude]
        public readonly string $apiPublicKey,
        #[JMS\SerializedName('apiKey')]
        public readonly string $apiSecretKey,
        #[JMS\Exclude]
        public readonly string $endpointSecret,
        #[JMS\Exclude]
        public readonly int $eventTolerance,
        #[JMS\SerializedName('stripeVersion')]
        public readonly string $stripeVersion = '2022-08-01',
    ) {
    }

    public function getEndpointSecret(): string
    {
        return $this->endpointSecret;
    }

    public function getEventTolerance(): int
    {
        return $this->eventTolerance;
    }
}
