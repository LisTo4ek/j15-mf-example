<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Report\Service;

use App\Domain\Report\GenerateProcessor\GenerateProcessorRegistry;
use App\Domain\Report\Processor\ReportProcessor;
use App\Domain\Report\Service\ReportGenerateService;
use App\Domain\Report\Service\ReportStorageService;
use App\Entity\Report;
use App\Service\Export\Data\DataSourceInterface;
use App\Service\Export\Enum\Format;
use App\Service\Export\Exception\ExportStorageException;
use App\Service\Export\ExportService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ReportGenerateServiceTest extends TestCase
{
    private ReportProcessor|MockObject|null $reportProcessor = null;
    private GenerateProcessorRegistry|MockObject|null $registry = null;
    private ExportService|MockObject|null $exportService = null;
    private ReportStorageService|MockObject|null $storageService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->reportProcessor = $this->createMock(ReportProcessor::class);
        $this->registry = $this->createMock(GenerateProcessorRegistry::class);
        $this->exportService = $this->createMock(ExportService::class);
        $this->storageService = $this->createMock(ReportStorageService::class);
    }

    protected function tearDown(): void
    {
        $this->reportProcessor = null;
        $this->registry = null;
        $this->exportService = null;
        $this->storageService = null;

        parent::tearDown();
    }

    /**
     * @throws \Throwable
     * @throws Exception
     */
    #[Test]
    public function testGenerate(): void
    {
        $code = 'code';
        $report = $this->createMock(Report::class);
        $report->method('getCode')->willReturn($code);
        $data = $this->createMock(DataSourceInterface::class);
        $filename = $code . '.csv';

        $this->reportProcessor->expects(self::once())
            ->method('generateStart')
            ->with($report);

        $this->registry->expects(self::once())
            ->method('generate')
            ->with($report)
            ->willReturn($data);

        $this->exportService->expects(self::once())
            ->method('export')
            ->with($data, Format::CSV)
            ->willReturn($filename);

        $this->storageService->expects(self::once())
            ->method('upload')
            ->with($code, $filename);

        $this->reportProcessor->expects(self::once())
            ->method('generateFinish')
            ->with($report);

        $this->createService()->generate($report);
    }

    /**
     * @throws \Throwable
     * @throws Exception
     */
    #[Test]
    public function testGenerateExportFail(): void
    {
        $code = 'code';
        $report = $this->createMock(Report::class);
        $report->method('getCode')->willReturn($code);
        $data = $this->createMock(DataSourceInterface::class);
        $exception = new ExportStorageException('export error');

        $this->reportProcessor->expects(self::once())
            ->method('generateStart')
            ->with($report);

        $this->registry->expects(self::once())
            ->method('generate')
            ->with($report)
            ->willReturn($data);

        $this->exportService->expects(self::once())
            ->method('export')
            ->with($data, Format::CSV)
            ->willThrowException($exception);

        $this->storageService->expects(self::never())
            ->method('upload');

        $this->reportProcessor->expects(self::never())
            ->method('generateFinish');

        $this->reportProcessor->expects(self::once())
            ->method('fail')
            ->with($report, $exception->getMessage());

        self::expectException(ExportStorageException::class);

        $this->createService()->generate($report);
    }

    private function createService(): ReportGenerateService
    {
        return new ReportGenerateService(
            $this->reportProcessor,
            $this->registry,
            $this->exportService,
            $this->storageService,
            false,
        );
    }
}
