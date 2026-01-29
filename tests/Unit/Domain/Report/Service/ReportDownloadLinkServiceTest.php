<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Report\Service;

use App\Domain\Report\Processor\ReportProcessor;
use App\Domain\Report\Service\ReportDownloadLinkGenerator;
use App\Domain\Report\Service\ReportDownloadLinkService;
use App\Domain\Report\Service\ReportStorageService;
use App\Entity\Enum\ReportType;
use App\Entity\Report;
use App\Entity\ReportUser;
use App\Service\MailService\MailService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ReportDownloadLinkServiceTest extends TestCase
{
    private ReportDownloadLinkGenerator|MockObject|null $linkGenerator = null;
    private ReportProcessor|MockObject|null $reportProcessor = null;
    private MailService|MockObject|null $mailService = null;
    private ReportStorageService|MockObject|null $reportStorageService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->linkGenerator = $this->createMock(ReportDownloadLinkGenerator::class);
        $this->reportProcessor = $this->createMock(ReportProcessor::class);
        $this->mailService = $this->createMock(MailService::class);
        $this->reportStorageService = $this->createMock(ReportStorageService::class);
    }

    protected function tearDown(): void
    {
        $this->linkGenerator = null;
        $this->reportProcessor = null;
        $this->mailService = null;
        $this->reportStorageService = null;

        parent::tearDown();
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testSendDownloadLink(): void
    {
        $report = $this->createReport();
        $publicLink = 'https://example.com/report/1';
        $privateLink = 'private-link';

        $this->linkGenerator
            ->expects($this->once())
            ->method('generate')
            ->with($report)
            ->willReturn($publicLink);

        $this->reportStorageService->expects($this->once())
            ->method('getPrivateDownloadLink')
            ->with($report->getCode())
            ->willReturn($privateLink);

        $this->mailService
            ->expects($this->once())
            ->method('sendReport');

        $this->reportProcessor
            ->expects($this->once())
            ->method('linkSent')
            ->with($report, $privateLink);

        $this->createService()->sendPublicDownloadLink($report);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    public function testSendDownloadLinkThrowsException(): void
    {
        $report = $this->createReport();
        $link = 'https://example.com/report/1';
        $privateLink = 'private-link';
        $exceptionMessage = 'Mail service error';

        $this->linkGenerator
            ->expects($this->once())
            ->method('generate')
            ->with($report)
            ->willReturn($link);

        $this->reportStorageService->expects($this->once())
            ->method('getPrivateDownloadLink')
            ->with($report->getCode())
            ->willReturn($privateLink);

        $this->mailService
            ->expects($this->once())
            ->method('sendReport')
            ->willThrowException(new \RuntimeException($exceptionMessage));

        $this->reportProcessor
            ->expects($this->once())
            ->method('fail')
            ->with($report, $exceptionMessage);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage($exceptionMessage);

        $this->createService()->sendPublicDownloadLink($report);
    }

    private function createReport(): Report
    {
        $user = new ReportUser(
            'id',
            'name',
            'email',
        );

        return new Report(
            'code',
            ReportType::CHARGES,
            $user,
            [],
        );
    }

    private function createService(): ReportDownloadLinkService
    {
        return new ReportDownloadLinkService(
            $this->linkGenerator,
            $this->reportProcessor,
            $this->mailService,
            $this->reportStorageService,
        );
    }
}
