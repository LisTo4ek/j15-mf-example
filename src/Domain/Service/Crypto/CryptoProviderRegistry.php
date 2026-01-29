<?php

declare(strict_types=1);

namespace App\Domain\Service\Crypto;

use App\Entity\Enum\CryptoProvider;
use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

class CryptoProviderRegistry
{
    /** @param array<CryptoProviderInterface> $cryptoProviders */
    public function __construct(
        #[TaggedIterator(tag: 'app.crypto.provider')] private readonly iterable $cryptoProviders,
        private readonly CryptoConfig $config,
    ) {
    }

    public function getProvider(): CryptoProvider
    {
        return $this->config->provider;
    }

    public function encrypt(string $plainText, ?CryptoProvider $provider = null): ?string
    {
        $provider ??= $this->getProvider();

        foreach ($this->cryptoProviders as $cryptoProvider) {
            if ($cryptoProvider->hasSupport($provider)) {
                return $cryptoProvider->encrypt($plainText);
            }
        }

        return null;
    }

    public function decrypt(string $cipherText, ?CryptoProvider $provider = null): ?string
    {
        $provider ??= $this->getProvider();

        foreach ($this->cryptoProviders as $cryptoProvider) {
            if ($cryptoProvider->hasSupport($provider)) {
                return $cryptoProvider->decrypt($cipherText);
            }
        }

        return null;
    }
}
