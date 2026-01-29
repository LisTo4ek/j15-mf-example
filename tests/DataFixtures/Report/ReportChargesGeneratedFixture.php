<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Report;

use App\Entity\Enum\ReportStatus;

final class ReportChargesGeneratedFixture extends ReportAbstractFixture
{
    public const string REFERENCE = 'ef70b7fa-6214-4956-ba14-05e9e87574dd';
    public const ReportStatus REPORT_STATUS = ReportStatus::GENERATED;
}
