<?php

declare(strict_types=1);

namespace App\Domain\Report\Service;

use App\Domain\Report\GenerateProcessor\GenerateProcessorRegistry;
use App\Domain\Report\Processor\ReportProcessor;
use App\Entity\Report;
use App\Service\Export\Enum\Format;
use App\Service\Export\ExportService;

class ReportGenerateService
{
    public function __construct(
        private readonly ReportProcessor $reportProcessor,
        private readonly GenerateProcessorRegistry $generatorProcessor,
        private readonly ExportService $exportService,
        private readonly ReportStorageService $reportStorageService,
        private readonly bool $appDebug,
    ) {
    }

    /**
     * @throws \Throwable
     */
    public function generate(Report $report): void
    {
        try {
            $this->reportProcessor->generateStart($report);
            $data = $this->generatorProcessor->generate($report);
            $filename = $this->exportService->export($data, Format::CSV);
            $this->reportStorageService->upload($report->getCode(), $filename);
            $this->reportProcessor->generateFinish($report);
        } catch (\Throwable $e) {
            $this->reportProcessor->fail($report, $e->getMessage());

            throw $e;
        } finally {
            if (!$this->appDebug && isset($filename) && \file_exists($filename)) {
                \unlink($filename);
            }
        }
    }
}
