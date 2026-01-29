<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Report\Handler;

use App\Domain\Report\Exception\ReportRuntimeException;
use App\Domain\Report\Handler\SendDownloadLinkHandler;
use App\Domain\Report\Message\SendDownloadLinkMessage;
use App\Domain\Report\Service\ReportDownloadLinkService;
use App\Domain\Report\Service\ReportProvider;
use App\Entity\Enum\ReportStatus;
use App\Entity\Report;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class SendDownloadLinkHandlerTest extends TestCase
{
    private ReportProvider|MockObject|null $reportProvider = null;
    private ReportDownloadLinkService|MockObject|null $service = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->reportProvider = $this->createMock(ReportProvider::class);
        $this->service = $this->createMock(ReportDownloadLinkService::class);
        $this->logger = $this->createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->reportProvider = null;
        $this->service = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    public function testInvoke(): void
    {
        $reportId = 1;
        $message = $this->createMessage($reportId);
        $handler = $this->createHandler();

        $report = $this->createMock(Report::class);

        $this->reportProvider
            ->expects(self::once())
            ->method('getReport')
            ->with($reportId, ReportStatus::GENERATED)
            ->willReturn($report);

        $this->service
            ->expects(self::once())
            ->method('sendPublicDownloadLink')
            ->with($report);

        $this->logger
            ->expects(self::never())
            ->method('error');

        $handler($message);
    }

    /**
     * @throws Exception
     */
    public function testInvokeWhenExceptionThrows(): void
    {
        $reportId = 1;
        $message = $this->createMessage($reportId);
        $handler = $this->createHandler();

        $exception = new ReportRuntimeException();

        $this->reportProvider
            ->expects(self::once())
            ->method('getReport')
            ->with($reportId, ReportStatus::GENERATED)
            ->willThrowException($exception);

        $this->service
            ->expects(self::never())
            ->method('sendPublicDownloadLink');

        $this->logger
            ->expects(self::once())
            ->method('error')
            ->with($exception);

        $handler($message);
    }

    private function createMessage(int $reportId = 1): SendDownloadLinkMessage
    {
        return new SendDownloadLinkMessage($reportId);
    }

    private function createHandler(): SendDownloadLinkHandler
    {
        return new SendDownloadLinkHandler(
            $this->reportProvider,
            $this->service,
            $this->logger
        );
    }
}
