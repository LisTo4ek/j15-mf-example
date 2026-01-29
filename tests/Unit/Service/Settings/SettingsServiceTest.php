<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Settings;

use App\Entity\Enum\SettingsType;
use App\Entity\Settings;
use App\Repository\Settings\SettingsRepository;
use App\Service\Settings\SettingsService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class SettingsServiceTest extends TestCase
{
    private SettingsRepository|MockObject|null $settingsRepository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->settingsRepository = self::createMock(SettingsRepository::class);
    }

    protected function tearDown(): void
    {
        $this->settingsRepository = null;

        parent::tearDown();
    }

    #[Test]
    public function testWhenRepositoryNotFoundEntityWillReturnNull(): void
    {
        $name = 'test';
        $this->settingsRepository->expects(self::once())
            ->method('findByName')
            ->with($name)
            ->willReturn(null);

        $service = $this->createService();

        $result = $service->getValue($name);

        self::assertNull($result);
    }

    #[Test]
    #[DataProvider('settingsTypesDataProvider')]
    public function testWhenRepositoryReturnEntityWillReturnFormattedValue(
        SettingsType $type,
        callable $assertion,
    ): void {
        $name = 'test';
        $value = '0';

        $entity = $this->createSettings($name, $type, $value);

        $this->settingsRepository->expects(self::once())
            ->method('findByName')
            ->with($name)
            ->willReturn($entity);

        $service = $this->createService();

        $result = $service->getValue($name);

        $assertion($result);
    }

    /**
     * @return iterable<string, array{SettingsType, callable}>
     */
    public static function settingsTypesDataProvider(): iterable
    {
        foreach (SettingsType::cases() as $type) {
            $typeValue = $type->value;

            yield "with type $typeValue" => [
                $type,
                self::getAsset($type),
            ];
        }
    }

    private function createSettings(
        string $name,
        SettingsType $type,
        string $value,
    ): Settings {
        return new Settings($name, $type, $value);
    }

    private static function getAsset(SettingsType $type): callable
    {
        return match ($type) {
            SettingsType::INTEGER => self::assertIsInt(...),
            SettingsType::BOOLEAN => self::assertIsBool(...),
            default => self::assertIsString(...),
        };
    }

    private function createService(): SettingsService
    {
        return new SettingsService($this->settingsRepository);
    }
}
