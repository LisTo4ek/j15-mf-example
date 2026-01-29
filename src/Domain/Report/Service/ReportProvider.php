<?php

declare(strict_types=1);

namespace App\Domain\Report\Service;

use App\Domain\Report\Exception\ReportRuntimeException;
use App\Entity\Enum\ReportStatus;
use App\Entity\Report;
use App\Repository\Report\ReportRepository;

class ReportProvider
{
    public function __construct(
        private readonly ReportRepository $reportRepository,
    ) {
    }

    /**
     * @throws ReportRuntimeException
     */
    public function getReport(int $reportId, ReportStatus $status): Report
    {
        $report = $this->reportRepository->find($reportId);
        if ($report === null) {
            throw new ReportRuntimeException('Report is not found.');
        }

        if ($report->getStatus() !== $status) {
            throw new ReportRuntimeException('Report is not in required status: ' . $status->value);
        }

        return $report;
    }
}
