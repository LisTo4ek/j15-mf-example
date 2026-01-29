<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing;

use App\Provider\ProviderConfig;

class TotalProcessingConfig extends ProviderConfig
{
    public function __construct(
        public readonly string $entityId,
        public readonly string $token,
        public readonly int $testMode,
        public readonly string $providerProxy,
    ) {
    }
}
