<?php

declare(strict_types=1);

namespace App\Domain\Report\Message;

use App\Domain\Validation\ContainsReportNotExpiredDownloadLink;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\Enum\ReportStatus;
use App\Entity\Report;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

final readonly class DownloadMessage implements MessageInterface, LockObjectMessageInterface
{
    private function __construct(
        #[ContainsValidStatus(expectedStatuses: [ReportStatus::LINK_SENT])]
        #[ContainsReportNotExpiredDownloadLink]
        public Report $report,
    ) {
    }

    public static function create(
        Report $report,
    ): self {
        return new self($report);
    }

    public function getLockObject(): Report
    {
        return $this->report;
    }
}
