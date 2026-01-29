<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\AutoCapture;

use App\Domain\Charge\Service\AutoCapture\AutoCaptureTimeLimitService;
use App\Entity\Enum\SettingsName;
use App\Service\Settings\SettingsService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class AutoCaptureTimeLimitServiceTest extends TestCase
{
    private SettingsService|MockObject|null $settingsService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->settingsService = $this->createMock(SettingsService::class);
    }

    protected function tearDown(): void
    {
        $this->settingsService = null;
        parent::tearDown();
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('getAuthorizedStartedFromDataProvider')]
    public function testGetAuthorizedStartedFrom(
        ?int $days,
        string $now,
        string $exp,
    ): void {
        $now = new \DateTimeImmutable($now);

        $this->settingsService->expects(self::once())
            ->method('getValue')
            ->with(SettingsName::AUTO_CAPTURE_AUTHORIZED_LATER_THAN_DAYS_AGO)
            ->willReturn($days);

        $service = $this->createService();

        $result = $service->getAuthorizedStartedFrom($now);

        self::assertEquals($exp, $result->format('Y-m-d H:i:s'));
    }

    /**
     * @throws \Exception
     */
    #[Test]
    #[DataProvider('getAuthorizedLimitTimeDataProvider')]
    public function testGetAuthorizedLimitTime(
        ?int $hours,
        string $now,
        string $exp,
    ): void {
        $now = new \DateTimeImmutable($now);

        $this->settingsService->expects(self::once())
            ->method('getValue')
            ->with(SettingsName::AUTO_CAPTURE_DELAY_HOURS)
            ->willReturn($hours);

        $service = $this->createService();

        $result = $service->getAuthorizedLimitTime($now);

        self::assertEquals($exp, $result->format('Y-m-d H:i:s'));
    }

    /**
     * @return iterable<array{int|null, string, string}>
     */
    public static function getAuthorizedStartedFromDataProvider(): iterable
    {
        yield 'default 14d on friday' => [
            null,
            '2024-08-09 10:11:30',
            '2024-07-26 10:11:30',
        ];

        yield '-2d on friday' => [
            2,
            '2024-08-09 10:11:30',
            '2024-08-07 10:11:30',
        ];

        yield '-7d on wednesday' => [
            7,
            '2024-08-06 09:30:00',
            '2024-07-30 09:30:00',
        ];
    }

    /**
     * @return iterable<array{int|null, string, string}>
     */
    public static function getAuthorizedLimitTimeDataProvider(): iterable
    {
        yield 'default 72h on friday' => [
            null,
            '2024-08-09 10:11:30',
            '2024-08-06 10:11:30',
        ];

        yield '-20h on friday' => [
            20,
            '2024-08-09 10:11:30',
            '2024-08-08 14:11:30',
        ];

        yield '-20h on monday' => [
            20,
            '2024-08-05 10:11:30',
            '2024-08-02 14:11:30',
        ];

        yield '-72h on monday' => [
            72,
            '2024-08-05 10:11:30',
            '2024-07-31 10:11:30',
        ];

        yield '-72h on tuesday' => [
            72,
            '2024-08-06 09:30:00',
            '2024-08-01 09:30:00',
        ];

        yield '-72h on wednesday' => [
            72,
            '2024-08-06 09:30:00',
            '2024-08-01 09:30:00',
        ];
    }

    private function createService(): AutoCaptureTimeLimitService
    {
        return new AutoCaptureTimeLimitService(
            $this->settingsService,
        );
    }
}
