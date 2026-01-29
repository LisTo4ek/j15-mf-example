<?php

declare(strict_types=1);

namespace App\Service\Aws\Kms;

use App\Domain\Service\Crypto\CryptoProviderInterface;
use App\Entity\Enum\CryptoProvider;
use App\Service\Log\ExceptionLogger;
use Aws\Kms\KmsClient;

class KmsService implements CryptoProviderInterface
{
    public function __construct(
        private readonly KmsClient $kmsClient,
        private readonly ExceptionLogger $exceptionLogger,
        private readonly KmsConfig $kmsConfig,
    ) {
    }

    public function hasSupport(CryptoProvider $provider): bool
    {
        return $provider->isAwsKms();
    }

    public function encrypt(string $plainText): ?string
    {
        try {
            $result = $this->kmsClient->encrypt([
                'KeyId' => $this->kmsConfig->keyId,
                'Plaintext' => $plainText,
            ]);

            $ciphertext = $result->get('CiphertextBlob');

            return $ciphertext ? \base64_encode($ciphertext) : null;
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);

            return null;
        }
    }

    public function decrypt(string $cipherText): ?string
    {
        try {
            $result = $this->kmsClient->decrypt([
                'CiphertextBlob' => \base64_decode($cipherText, true),
            ]);

            return $result->get('Plaintext');
        } catch (\Throwable $e) {
            $this->exceptionLogger->error($e);

            return null;
        }
    }
}
