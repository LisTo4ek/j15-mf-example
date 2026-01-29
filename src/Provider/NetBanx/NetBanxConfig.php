<?php

declare(strict_types=1);

namespace App\Provider\NetBanx;

use App\Provider\ProviderConfig;

final class NetBanxConfig extends ProviderConfig
{
    public function __construct(
        public readonly string $accountNumber,
        public readonly string $storeId,
        public readonly string $storePassword,
        public readonly bool $testMode,
    ) {
    }
}
