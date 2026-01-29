<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Report;

use App\Entity\Enum\ReportStatus;

final class ReportChargesScheduledFixture extends ReportAbstractFixture
{
    public const string REFERENCE = '45ba5095-bfe6-4b4d-b5af-ed8b9c27eacc';
    public const ReportStatus REPORT_STATUS = ReportStatus::SCHEDULED;
}
