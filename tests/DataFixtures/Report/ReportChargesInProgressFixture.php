<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Report;

use App\Entity\Enum\ReportStatus;

final class ReportChargesInProgressFixture extends ReportAbstractFixture
{
    public const string REFERENCE = '92ef0721-d69a-4e5e-b9b2-61c6b7ef8c9e';
    public const ReportStatus REPORT_STATUS = ReportStatus::IN_PROGRESS;
}
