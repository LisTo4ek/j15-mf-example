<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Report\Processor;

use App\Domain\Report\Processor\ReportProcessor;
use App\Entity\Checkout;
use App\Entity\Enum\ReportStatus;
use App\Entity\Enum\ReportType;
use App\Entity\Report;
use App\Entity\ReportUser;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Report\ReportChargesGeneratedFixture;
use App\Tests\DataFixtures\Report\ReportChargesInProgressFixture;
use App\Tests\DataFixtures\Report\ReportChargesScheduledFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use Doctrine\ORM\Exception\ORMException;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Uid\Uuid;

class ReportProcessorTest extends FixtureAwareTestCase
{
    private ?ReportProcessor $processor = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->processor = self::getContainer()->get(ReportProcessor::class);
    }

    protected function tearDown(): void
    {
        $this->processor = null;

        parent::tearDown();
    }

    #[Test]
    public function testCreateWillCreateNewReport(): void
    {
        $code = Uuid::v7()->toRfc4122();
        $repository = $this->em->getRepository(Report::class);

        $report = $repository->findOneBy(['code' => $code]);

        if (!empty($report)) {
            self::fail('Report already exists');
        }

        $reportUser = new ReportUser(
            'id',
            'test_last_name',
            'test_email'
        );
        $parameters = ['a' => 1, 'b' => 2];
        $report = new Report(
            $code,
            ReportType::CHARGES,
            $reportUser,
            $parameters,
        );

        $this->processor->create($report);

        /** @var Report $verifyReport */
        $verifyReport = $repository->findOneBy(['code' => $code]);

        self::assertInstanceOf(Report::class, $verifyReport);
        self::assertNotNull($verifyReport->getId());
        self::assertSame($code, $verifyReport->getCode());
        self::assertSame(ReportType::CHARGES, $verifyReport->getType());
        self::assertSame($reportUser->getId(), $verifyReport->getUser()->getId());
        self::assertSame($reportUser->getName(), $verifyReport->getUser()->getName());
        self::assertSame($reportUser->getEmail(), $verifyReport->getUser()->getEmail());
        self::assertSame($parameters, $verifyReport->getParameters());
        self::assertSame(ReportStatus::SCHEDULED, $verifyReport->getStatus());
        self::assertNull($verifyReport->getDescription());
        self::assertNull($verifyReport->getDownloadLink());
        self::assertNull($verifyReport->getStartedAt());
        self::assertNull($verifyReport->getProcessedAt());
        self::assertNull($verifyReport->getLinkSentAt());
        self::assertNull($verifyReport->getDownloadedAt());
    }

    /**
     * @throws ORMException
     */
    #[Test]
    public function testGenerateStartWillUpdateReportStatusToInProgress(): void
    {
        $this->addFixture(ReportChargesScheduledFixture::class);
        $this->executeFixtures();

        $repository = $this->em->getRepository(Report::class);

        /** @var Report|null $report */
        $report = $repository->findOneBy(['code' => ReportChargesScheduledFixture::REFERENCE]);
        if (!$report) {
            self::reportIsNotFound();
        }

        $this->processor->generateStart($report);

        $this->em->refresh($report);

        self::assertSame(ReportStatus::IN_PROGRESS, $report->getStatus());
        self::assertNotNull($report->getStartedAt());
    }

    /**
     * @throws ORMException
     */
    #[Test]
    public function testGenerateFinishWillUpdateReportStatusToGenerated(): void
    {
        $this->addFixture(ReportChargesInProgressFixture::class);
        $this->executeFixtures();

        $repository = $this->em->getRepository(Report::class);

        /** @var Report|null $report */
        $report = $repository->findOneBy(['code' => ReportChargesInProgressFixture::REFERENCE]);
        if (!$report) {
            self::reportIsNotFound();
        }

        $this->processor->generateFinish($report);

        $this->em->refresh($report);

        self::assertSame(ReportStatus::GENERATED, $report->getStatus());
        self::assertNotNull($report->getProcessedAt());
    }

    /**
     * @throws ORMException
     */
    #[Test]
    public function testFailWillUpdateReportStatusToFailure(): void
    {
        $this->addFixture(ReportChargesInProgressFixture::class);
        $this->executeFixtures();

        $repository = $this->em->getRepository(Report::class);

        /** @var Report|null $report */
        $report = $repository->findOneBy(['code' => ReportChargesInProgressFixture::REFERENCE]);
        if (!$report) {
            self::reportIsNotFound();
        }

        $description = 'Some error description';
        $this->processor->fail($report, $description);

        $this->em->refresh($report);

        self::assertSame(ReportStatus::FAILURE, $report->getStatus());
        self::assertNotNull($report->getProcessedAt());
        self::assertSame($description, $report->getDescription());
    }

    /**
     * @throws ORMException
     */
    #[Test]
    public function testLinkSentWillUpdateReportStatusToLinkSent(): void
    {
        $this->addFixture(ReportChargesGeneratedFixture::class);
        $this->executeFixtures();

        $repository = $this->em->getRepository(Report::class);

        /** @var Report|null $report */
        $report = $repository->findOneBy(['code' => ReportChargesGeneratedFixture::REFERENCE]);
        if (!$report) {
            self::reportIsNotFound();
        }

        $link = 'https://example.com/' . \uniqid();

        $this->processor->linkSent($report, $link);

        $this->em->refresh($report);

        self::assertSame(ReportStatus::LINK_SENT, $report->getStatus());
        self::assertNotNull($report->getLinkSentAt());
    }

    private static function reportIsNotFound(): void
    {
        self::fail('Report is not exists');
    }
}
