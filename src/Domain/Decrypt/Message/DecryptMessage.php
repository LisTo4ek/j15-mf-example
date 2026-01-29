<?php

declare(strict_types=1);

namespace App\Domain\Decrypt\Message;

use App\Entity\Enum\CryptoProvider;
use App\MessageBus\MessageInterface;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class DecryptMessage implements MessageInterface
{
    private function __construct(
        #[Assert\NotBlank(normalizer: 'trim')]
        public string $encryptedText,
        public CryptoProvider $provider,
    ) {
    }

    public static function create(string $encryptedText, CryptoProvider $provider): self
    {
        return new self($encryptedText, $provider);
    }
}
