<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Decrypt\Message;

use App\Domain\Decrypt\Message\DecryptMessage;
use App\Entity\Enum\CryptoProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DecryptMessageTest extends TestCase
{
    #[Test]
    public function testCreateWillCreateNewDecryptMessage(): void
    {
        $encryptedText = 'testEncryptedText';
        $cryptoProvider = CryptoProvider::AWS_KMS;

        $message = DecryptMessage::create($encryptedText, $cryptoProvider);

        self::assertInstanceOf(DecryptMessage::class, $message);
        self::assertEquals($encryptedText, $message->encryptedText);
        self::assertEquals($cryptoProvider, $message->provider);
    }
}
