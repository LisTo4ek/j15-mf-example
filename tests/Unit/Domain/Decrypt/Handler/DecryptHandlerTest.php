<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Decrypt\Handler;

use App\Domain\Decrypt\Handler\DecryptHandler;
use App\Domain\Decrypt\Message\DecryptMessage;
use App\Domain\Service\Crypto\CryptoProviderRegistry;
use App\Entity\Enum\CryptoProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class DecryptHandlerTest extends TestCase
{
    private CryptoProviderRegistry|MockObject|null $cryptoProviderRegistry;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->cryptoProviderRegistry = $this->createMock(CryptoProviderRegistry::class);
    }

    protected function tearDown(): void
    {
        $this->cryptoProviderRegistry = null;

        parent::tearDown();
    }

    #[Test]
    public function testInvokeWhenCryptoProviderRegistryReturnPlainText(): void
    {
        $encryptedText = 'testEncryptedText';
        $cryptoProvider = CryptoProvider::PLAIN;

        $plainText = 'testPlainText';

        $this->cryptoProviderRegistry
            ->expects(self::exactly(1))
            ->method('decrypt')
            ->with($encryptedText, self::isInstanceOf(CryptoProvider::class))
            ->willReturnCallback(
                static function (string $encryptedText, CryptoProvider $cryptoProvider) use ($plainText) {
                    return $cryptoProvider->isPlain()
                        ? $plainText
                        : null;
                }
            );

        $handler = $this->createHandler();

        $result = $handler(DecryptMessage::create($encryptedText, $cryptoProvider));

        self::assertEquals($plainText, $result->getObject());
    }

    #[Test]
    public function testInvokeWhenCryptoProviderRegistryReturnNull(): void
    {
        $encryptedText = 'testEncryptedText';

        $plainText = null;

        $this->cryptoProviderRegistry
            ->expects(self::once())
            ->method('decrypt')
            ->with($encryptedText, self::isInstanceOf(CryptoProvider::class))
            ->willReturn($plainText);

        $handler = $this->createHandler();

        $result = $handler(DecryptMessage::create($encryptedText, CryptoProvider::AWS_KMS));

        self::assertEquals($plainText, $result->getObject());
    }

    public function createHandler(): DecryptHandler
    {
        return new DecryptHandler(
            $this->cryptoProviderRegistry,
        );
    }
}
