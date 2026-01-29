<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Report;

use App\Entity\Enum\ReportStatus;

final class ReportChargesDownloadedFixture extends ReportAbstractFixture
{
    public const string REFERENCE = 'ebabd89c-394f-4ffe-8e58-a5ebc2340130';
    public const ReportStatus REPORT_STATUS = ReportStatus::DOWNLOADED;
}
