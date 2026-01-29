<?php

declare(strict_types=1);

namespace App\Provider\Tp;

class TpConfig
{
    public function __construct(
        public readonly string $entityId,
        public readonly string $token,
        public readonly bool $testMode,
        public readonly string $providerProxy,
    ) {
    }
}
