<?php

declare(strict_types=1);

namespace App\Domain\Service\Crypto;

use App\Entity\Enum\CryptoProvider;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.crypto.provider')]
interface CryptoProviderInterface
{
    public function hasSupport(CryptoProvider $provider): bool;

    public function encrypt(string $plainText): ?string;

    public function decrypt(string $cipherText): ?string;
}
