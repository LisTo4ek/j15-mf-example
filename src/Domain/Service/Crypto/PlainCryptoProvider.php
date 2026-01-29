<?php

declare(strict_types=1);

namespace App\Domain\Service\Crypto;

use App\Entity\Enum\CryptoProvider;

class PlainCryptoProvider implements CryptoProviderInterface
{
    public function hasSupport(CryptoProvider $provider): bool
    {
        return $provider->isPlain();
    }

    public function encrypt(string $plainText): ?string
    {
        return $plainText;
    }

    public function decrypt(string $cipherText): ?string
    {
        return $cipherText;
    }
}
