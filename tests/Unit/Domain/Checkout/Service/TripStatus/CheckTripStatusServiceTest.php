<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\TripStatus;

use App\Domain\Checkout\Dto\CheckTripStatusDto;
use App\Domain\Checkout\Service\TripStatus\CheckTripStatusService;
use App\Entity\Enum\TripStatus;
use App\Service\Erp\ErpService;
use App\Service\Erp\Response\Resource\TripInfo;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckTripStatusServiceTest extends TestCase
{
    private ErpService|MockObject|null $erpService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->erpService = self::createMock(ErpService::class);
    }

    protected function tearDown(): void
    {
        $this->erpService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function checkTripStatusWhenTripReportIsFound(): void
    {
        $tripId = 'trip-id';
        $status = 'finished';
        $tripInfo = $this->createMock(TripInfo::class);
        $tripInfo->method('getStatus')->willReturn($status);

        $this->erpService
            ->expects(self::once())
            ->method('getTripReport')
            ->with($tripId)
            ->willReturn($tripInfo);

        $service = new CheckTripStatusService($this->erpService);
        $result = $service->checkTripStatus($tripId);

        self::assertInstanceOf(CheckTripStatusDto::class, $result);
        self::assertEquals($tripId, $result->tripId);
        self::assertEquals(TripStatus::FINISHED, $result->status);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function checkTripStatusWhenTripReportIsNotFound(): void
    {
        $tripId = 'trip-id';

        $this->erpService
            ->expects(self::once())
            ->method('getTripReport')
            ->with($tripId)
            ->willReturn(null);

        $service = new CheckTripStatusService($this->erpService);
        $result = $service->checkTripStatus($tripId);

        self::assertInstanceOf(CheckTripStatusDto::class, $result);
        self::assertEquals($tripId, $result->tripId);
        self::assertNull($result->status);
    }
}
