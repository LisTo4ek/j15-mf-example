<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Report;

use App\Entity\Enum\ReportStatus;
use App\Entity\Enum\ReportType;
use App\Entity\Report;
use App\Entity\ReportUser;
use App\Tests\Integration\Domain\Report\Parameters\Charges;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

abstract class ReportAbstractFixture extends Fixture
{
    public const string REFERENCE = '';

    public const string USER_ID = 'user-id';
    public const string USER_NAME = 'user-name';
    public const string USER_EMAIL = 'user-example@business-class.com';

    public const ReportType REPORT_TYPE = ReportType::CHARGES;
    public const ReportStatus REPORT_STATUS = ReportStatus::SCHEDULED;
    public const string DESCRIPTION = 'test description';
    public const string PRIVATE_DOWNLOAD_LINK = 'https://example.com/download-link';

    /**
     * @throws \DateInvalidOperationException
     */
    public function load(ObjectManager $manager): void
    {
        $reportUser = new ReportUser(
            id: static::USER_ID,
            name: static::USER_NAME,
            email: static::USER_EMAIL,
        );

        $parameters = match (static::REPORT_TYPE) {
            ReportType::CHARGES => Charges::full(),
        };

        $report = new Report(
            code: static::REFERENCE,
            type: static::REPORT_TYPE,
            user: $reportUser,
            parameters: $parameters,
        );

        switch (static::REPORT_STATUS) {
            case ReportStatus::IN_PROGRESS:
                $report->start();
                break;
            case ReportStatus::FAILURE:
                $report->start();
                $report->fail(static::DESCRIPTION);
                break;
            case ReportStatus::GENERATED:
                $report->start();
                $report->generated();
                break;
            case ReportStatus::LINK_SENT:
                $report->start();
                $report->generated();
                $report->linkSent(static::PRIVATE_DOWNLOAD_LINK);
                break;
            case ReportStatus::DOWNLOADED:
                $report->start();
                $report->generated();
                $report->linkSent(static::PRIVATE_DOWNLOAD_LINK);
                $report->downloaded();
                break;
            default:
                break;
        }

        $manager->persist($report);
        $manager->flush();

        $this->addReference(static::REFERENCE, $report);
    }
}
