<?php

declare(strict_types=1);

namespace App\Domain\Decrypt\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Decrypt\Message\DecryptMessage;
use App\Domain\Service\Crypto\CryptoProviderRegistry;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DecryptHandler
{
    public function __construct(
        private CryptoProviderRegistry $cryptoProviderRegistry,
    ) {
    }

    public function __invoke(DecryptMessage $message): HandlerResultDto
    {
        $value = $this->cryptoProviderRegistry->decrypt(
            $message->encryptedText,
            $message->provider
        );

        return HandlerResultDto::ok($value);
    }
}
