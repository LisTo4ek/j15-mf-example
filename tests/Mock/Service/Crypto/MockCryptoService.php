<?php

declare(strict_types=1);

namespace App\Tests\Mock\Service\Crypto;

use App\Domain\Service\Crypto\CryptoProviderInterface;
use App\Entity\Enum\CryptoProvider;

final class MockCryptoService implements CryptoProviderInterface
{
    public const string ENCRYPT_SUFFIX = '_encrypted';
    public const string DECRYPT_SUFFIX = '_decrypted';

    public function hasSupport(CryptoProvider $provider): bool
    {
        return true;
    }

    public function encrypt(string $plainText): string
    {
        return \sprintf('%s%s', $plainText, self::ENCRYPT_SUFFIX);
    }

    public function decrypt(string $cipherText): ?string
    {
        if ('null' === $cipherText) {
            return null;
        }

        return \sprintf('%s%s', $cipherText, self::DECRYPT_SUFFIX);
    }
}
