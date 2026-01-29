<?php

declare(strict_types=1);

namespace App\Provider\Amex;

use App\Provider\ProviderConfig;
use JMS\Serializer\Annotation as JMS;

class AmexConfig extends ProviderConfig
{
    public function __construct(
        protected readonly string $host,
        protected readonly string $apiVersion,
        #[JMS\SerializedName('merchantId')]
        protected readonly string $merchantId,
        protected readonly string $password,
        public readonly string $notificationSecret,
    ) {
    }
}
