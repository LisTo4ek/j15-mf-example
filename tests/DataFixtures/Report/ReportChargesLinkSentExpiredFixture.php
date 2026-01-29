<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Report;

use App\Entity\Enum\ReportStatus;
use App\Entity\Report;
use Doctrine\Persistence\ObjectManager;

final class ReportChargesLinkSentExpiredFixture extends ReportAbstractFixture
{
    public const string REFERENCE = '56c55548-c8f2-4169-9583-4c87129ca28c';
    public const ReportStatus REPORT_STATUS = ReportStatus::LINK_SENT;

    /**
     * @throws \DateInvalidOperationException
     */
    public function load(ObjectManager $manager): void
    {
        parent::load($manager);

        /**
         * @var Report $report
         */
        $report = $this->getReference(self::REFERENCE);

        $report->linkSent(
            ReportAbstractFixture::PRIVATE_DOWNLOAD_LINK,
            (new \DateTimeImmutable())->sub(new \DateInterval('PT22H')),
        );

        $manager->flush();
    }
}
