<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Report;

use App\Entity\Enum\ReportStatus;

final class ReportChargesLinkSentFixture extends ReportAbstractFixture
{
    public const string REFERENCE = 'e13983f6-5041-4f39-8041-a6693c5c50c6';
    public const ReportStatus REPORT_STATUS = ReportStatus::LINK_SENT;
}
