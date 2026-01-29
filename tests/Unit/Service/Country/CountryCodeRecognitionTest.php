<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Country;

use App\Service\Country\CountryCodeRecognition;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class CountryCodeRecognitionTest extends TestCase
{
    private const string DEFAULT_COUNTRY_CODE = 'USA';

    private LoggerInterface|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        $this->logger = $this->createMock(LoggerInterface::class);
    }

    public function tearDown(): void
    {
        $this->logger = null;
    }

    #[Test]
    #[DataProvider('existingAlpha2CountryCodeDataProvider')]
    public function testGetAlpha3CodeWhenCountryCodeExistWillReturnAlpha3Code(
        string $alpha2CountryCode,
        string $expectedAlpha3CountryCode,
    ): void {
        $this->logger->expects(self::never())
            ->method('warning');

        $service = $this->createService();

        $actualAlpha3CountryCode = $service->getAlpha3Code($alpha2CountryCode);

        self::assertSame($expectedAlpha3CountryCode, $actualAlpha3CountryCode);
    }

    #[Test]
    #[DataProvider('customAlpha2CountryCodeDataProvider')]
    public function testGetAlpha3CodeWhenCountryExistInCustomVocabularyWillReturnAlpha3Code(
        string $customAlpha2CountryCode,
        string $expectedAlpha3CountryCode,
    ): void {
        $this->logger->expects(self::never())
            ->method('warning');

        $service = $this->createService();

        $actualAlpha3CountryCode = $service->getAlpha3Code($customAlpha2CountryCode);

        self::assertSame($expectedAlpha3CountryCode, $actualAlpha3CountryCode);
    }

    #[Test]
    #[DataProvider('notExistAlpha2CountryCodeDataProvider')]
    public function testGetAlpha3CodeWhenCountryNotExistWillReturnDefaultAlpha3CodeAndLogCountry(
        string $notExistAlpha2CountryCode,
    ): void {
        $this->logger->expects(self::once())
            ->method('warning');

        $service = $this->createService();

        $actualAlpha3CountryCode = $service->getAlpha3Code($notExistAlpha2CountryCode);

        self::assertSame(self::DEFAULT_COUNTRY_CODE, $actualAlpha3CountryCode);
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function existingAlpha2CountryCodeDataProvider(): iterable
    {
        yield ['US', 'USA'];
        yield ['GB', 'GBR'];
        yield ['UA', 'UKR'];
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function customAlpha2CountryCodeDataProvider(): iterable
    {
        yield ['AC', 'GBR'];
    }

    /**
     * @return iterable<array{string}>
     */
    public static function notExistAlpha2CountryCodeDataProvider(): iterable
    {
        yield ['XX'];
        yield ['YY'];
    }

    private function createService(): CountryCodeRecognition
    {
        return new CountryCodeRecognition($this->logger);
    }
}
