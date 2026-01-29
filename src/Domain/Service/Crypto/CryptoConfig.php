<?php

declare(strict_types=1);

namespace App\Domain\Service\Crypto;

use App\Entity\Enum\CryptoProvider;

final readonly class CryptoConfig
{
    public CryptoProvider $provider;

    public function __construct(
        string $provider,
    ) {
        $this->provider = CryptoProvider::from($provider);
    }
}
