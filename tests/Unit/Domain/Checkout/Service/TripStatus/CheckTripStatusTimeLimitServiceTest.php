<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\TripStatus;

use App\Domain\Checkout\Service\TripStatus\CheckTripStatusTimeLimitService;
use App\Entity\Enum\SettingsName;
use App\Service\Settings\SettingsService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckTripStatusTimeLimitServiceTest extends TestCase
{
    private const string DATE_FORMAT = 'Y-m-d H:i:s';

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
            ->with(SettingsName::CHECK_TRIP_STATUS_LESS_DAYS_AGO)
            ->willReturn($days);

        $service = $this->createService();

        $result = $service->getAuthorizedStartedFrom($now);

        self::assertEquals($exp, $result->format(self::DATE_FORMAT));
    }

    /**
     * @throws \Exception
     */
    #[Test]
    public function testGetAuthorizedLimitTime(): void
    {
        $now = new \DateTimeImmutable();

        $service = $this->createService();

        $result = $service->getAuthorizedLimitTime();

        self::assertEquals($now->format(self::DATE_FORMAT), $result->format(self::DATE_FORMAT));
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

    private function createService(): CheckTripStatusTimeLimitService
    {
        return new CheckTripStatusTimeLimitService(
            $this->settingsService,
        );
    }
}
