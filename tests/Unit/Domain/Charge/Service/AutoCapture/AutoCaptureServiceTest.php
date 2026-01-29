<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\AutoCapture;

use App\Domain\Charge\Service\AutoCapture\AutoCaptureService;
use App\Domain\Charge\Service\AutoCapture\AutoCaptureTimeLimitService;
use App\Entity\Enum\SettingsName;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;
use App\Service\Settings\SettingsService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class AutoCaptureServiceTest extends TestCase
{
    private SettingsService|MockObject|null $settingsService = null;
    private CheckoutChargeRepository|MockObject|null $repository = null;
    private AutoCaptureTimeLimitService|MockObject|null $timeLimitService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->settingsService = $this->createMock(SettingsService::class);
        $this->repository = $this->createMock(CheckoutChargeRepository::class);
        $this->timeLimitService = $this->createMock(AutoCaptureTimeLimitService::class);
    }

    protected function tearDown(): void
    {
        $this->settingsService = null;
        $this->repository = null;
        $this->timeLimitService = null;
        parent::tearDown();
    }

    /**
     * @throws \Exception
     */
    #[Test]
    public function testGetScheduledIfNotEnabledWillReturnEmptyList(): void
    {
        $service = $this->createService();

        $this->settingsService->expects(self::once())
            ->method('getValue')
            ->with(SettingsName::AUTO_CAPTURE_ENABLED)
            ->willReturn(false);

        $this->timeLimitService->expects(self::never())
            ->method('getAuthorizedLimitTime');

        $this->repository->expects(self::never())
            ->method('buildMutator');

        $result = $service->getScheduledIds(10);

        self::assertEmpty($result);
    }

    /**
     * @throws \Exception
     * @throws Exception
     */
    #[Test]
    public function testGetScheduledIfEnabledWillReturnIds(): void
    {
        $service = $this->createService();

        $this->settingsService->expects(self::exactly(2))
            ->method('getValue')
            ->willReturnMap(
                [
                    [SettingsName::AUTO_CAPTURE_ENABLED, true],
                    [SettingsName::AUTO_CAPTURE_START_ID, 1],
                ]
            );

        $this->timeLimitService->expects(self::once())
            ->method('getAuthorizedStartedFrom')
            ->willReturn(new \DateTimeImmutable('-14 days'));

        $this->timeLimitService->expects(self::once())
            ->method('getAuthorizedLimitTime')
            ->willReturn(new \DateTimeImmutable());

        $mutator = $this->createMock(CheckoutChargeDoctrineMutator::class);
        $this->repository->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $ids = [1, 2, 3];

        $this->repository->expects(self::once())
            ->method('fetchColumn')
            ->with($mutator)
            ->willReturn($ids);

        $result = $service->getScheduledIds(10);

        self::assertEquals($ids, $result);
    }

    private function createService(): AutoCaptureService
    {
        return new AutoCaptureService(
            $this->settingsService,
            $this->repository,
            $this->timeLimitService,
        );
    }
}
