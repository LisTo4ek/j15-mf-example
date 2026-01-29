<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Report\Service;

use App\Domain\Report\Exception\ReportRuntimeException;
use App\Domain\Report\Service\ReportProvider;
use App\Entity\Enum\ReportStatus;
use App\Entity\Report;
use App\Repository\Report\ReportRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ReportProviderTest extends TestCase
{
    private ReportRepository|MockObject|null $reportRepository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->reportRepository = $this->createMock(ReportRepository::class);
    }

    protected function tearDown(): void
    {
        $this->reportRepository = null;

        parent::tearDown();
    }

    /**
     * @throws ReportRuntimeException
     * @throws Exception
     */
    #[Test]
    public function testGetReport(): void
    {
        $id = 1;
        $status = ReportStatus::SCHEDULED;

        $report = $this->createMock(Report::class);
        $report->expects($this->once())
            ->method('getStatus')
            ->willReturn($status);

        $this->reportRepository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($report);

        $result = $this->createService()->getReport($id, $status);

        self::assertSame($result, $report);
    }

    /**
     * @throws ReportRuntimeException
     * @throws Exception
     */
    #[Test]
    public function testGetReportWhenNotFound(): void
    {
        $id = 1;

        $this->reportRepository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        self::expectException(ReportRuntimeException::class);
        self::expectExceptionMessage('Report is not found.');

        $this->createService()->getReport($id, ReportStatus::SCHEDULED);
    }

    /**
     * @throws ReportRuntimeException
     * @throws Exception
     */
    #[Test]
    public function testGetReportWhenWrongStatus(): void
    {
        $id = 1;
        $status = ReportStatus::SCHEDULED;

        $report = $this->createMock(Report::class);
        $report->expects($this->once())
            ->method('getStatus')
            ->willReturn($status);

        $this->reportRepository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($report);

        self::expectException(ReportRuntimeException::class);
        self::expectExceptionMessage('Report is not in required status: generated');

        $this->createService()->getReport($id, ReportStatus::GENERATED);
    }

    private function createService(): ReportProvider
    {
        return new ReportProvider($this->reportRepository);
    }
}
