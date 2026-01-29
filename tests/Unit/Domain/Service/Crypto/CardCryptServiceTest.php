<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Service\Crypto;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Service\Crypto\CardCryptService;
use App\Domain\Service\Crypto\CryptoProviderRegistry;
use App\Entity\Enum\CryptoProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CardCryptServiceTest extends TestCase
{
    private CryptoProviderRegistry|MockObject|null $cryptoProviderRegistry = null;

    private const string CARDHOLDER_NAME = 'some_name';
    private const string CARD_NUMBER = 'test_number';
    private const string CARD_EXP_MONTH = 'test_exp_month';
    private const string CARD_EXP_YEAR = 'test_exp_year';
    private const string CARD_CVV = 'test_cvv';

    private const string CARD_NUMBER_HASH = 'test_number_hash';
    private const string CARD_EXP_MONTH_HASH = 'test_exp_month_hash';
    private const string CARD_EXP_YEAR_HASH = 'test_exp_year_hash';
    private const string CARD_CVV_HASH = 'test_cvv_hash';

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->cryptoProviderRegistry = self::createMock(CryptoProviderRegistry::class);
    }

    protected function tearDown(): void
    {
        $this->cryptoProviderRegistry = null;

        parent::tearDown();
    }

    #[Test]
    public function testEncryptCardDataWillEncryptDataAndReturnCardDetailsDto(): void
    {
        $dto = $this->createCardDetailsDto(false);

        $this->cryptoProviderRegistry->method('getProvider')
            ->willReturn(CryptoProvider::PLAIN);

        $this->cryptoProviderRegistry->expects(self::exactly(4))
            ->method('encrypt')
            ->willReturnCallback(static fn (string $value) => match ($value) {
                self::CARD_NUMBER => self::CARD_NUMBER_HASH,
                self::CARD_EXP_MONTH => self::CARD_EXP_MONTH_HASH,
                self::CARD_EXP_YEAR => self::CARD_EXP_YEAR_HASH,
                self::CARD_CVV => self::CARD_CVV_HASH,
                default => throw new \InvalidArgumentException('Unexpected value: ' . $value),
            });

        $service = $this->createService();

        $result = $service->encryptCardData($dto);

        self::assertInstanceOf(CardDetailsDto::class, $result);
        self::assertEquals(self::CARDHOLDER_NAME, $result->cardholderName);
        self::assertEquals(self::CARD_NUMBER_HASH, $result->cardNumber);
        self::assertEquals(self::CARD_EXP_MONTH_HASH, $result->cardExpMonth);
        self::assertEquals(self::CARD_EXP_YEAR_HASH, $result->cardExpYear);
        self::assertEquals(self::CARD_CVV_HASH, $result->cardSecurityCode);
    }

    #[Test]
    public function testDecryptCardDataWillDecryptDataAndReturnCardDetailsDto(): void
    {
        $dto = $this->createCardDetailsDto(true);

        $this->cryptoProviderRegistry->expects(self::exactly(4))
            ->method('decrypt')
            ->willReturnCallback(static fn (string $value) => match ($value) {
                self::CARD_NUMBER_HASH => self::CARD_NUMBER,
                self::CARD_EXP_MONTH_HASH => self::CARD_EXP_MONTH,
                self::CARD_EXP_YEAR_HASH => self::CARD_EXP_YEAR,
                self::CARD_CVV_HASH => self::CARD_CVV,
                default => throw new \InvalidArgumentException('Unexpected value: ' . $value),
            });

        $service = $this->createService();

        $result = $service->decryptCardData($dto);

        self::assertInstanceOf(CardDetailsDto::class, $result);
        self::assertEquals(self::CARDHOLDER_NAME, $result->cardholderName);
        self::assertEquals(self::CARD_NUMBER, $result->cardNumber);
        self::assertEquals(self::CARD_EXP_MONTH, $result->cardExpMonth);
        self::assertEquals(self::CARD_EXP_YEAR, $result->cardExpYear);
        self::assertEquals(self::CARD_CVV, $result->cardSecurityCode);
    }

    private function createService(): CardCryptService
    {
        return new CardCryptService(
            $this->cryptoProviderRegistry
        );
    }

    private function createCardDetailsDto(bool $encrypted): CardDetailsDto
    {
        if ($encrypted) {
            return CardDetailsDto::create(
                self::CARDHOLDER_NAME,
                self::CARD_NUMBER_HASH,
                self::CARD_EXP_MONTH_HASH,
                self::CARD_EXP_YEAR_HASH,
                self::CARD_CVV_HASH,
                CryptoProvider::AWS_KMS
            );
        } else {
            return CardDetailsDto::create(
                self::CARDHOLDER_NAME,
                self::CARD_NUMBER,
                self::CARD_EXP_MONTH,
                self::CARD_EXP_YEAR,
                self::CARD_CVV,
                CryptoProvider::AWS_KMS
            );
        }
    }
}
