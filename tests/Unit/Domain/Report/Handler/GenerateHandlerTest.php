<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Report\Handler;

use App\Domain\Report\Exception\ReportRuntimeException;
use App\Domain\Report\Handler\GenerateHandler;
use App\Domain\Report\Message\GenerateMessage;
use App\Domain\Report\Message\SendDownloadLinkMessage;
use App\Domain\Report\Service\ReportGenerateService;
use App\Domain\Report\Service\ReportProvider;
use App\Entity\Enum\ReportStatus;
use App\Entity\Report;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

class GenerateHandlerTest extends TestCase
{
    private ReportProvider|MockObject|null $reportProvider = null;
    private ReportGenerateService|MockObject|null $service = null;
    private MessageBusInterface|MockObject|null $bus = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->reportProvider = $this->createMock(ReportProvider::class);
        $this->service = $this->createMock(ReportGenerateService::class);
        $this->bus = $this->createMock(MessageBusInterface::class);
        $this->logger = $this->createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->reportProvider = null;
        $this->service = null;
        $this->bus = null;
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
            ->with($reportId, ReportStatus::SCHEDULED)
            ->willReturn($report);

        $this->service
            ->expects(self::once())
            ->method('generate')
            ->with($report);

        $this->bus
            ->expects(self::once())
            ->method('dispatch')
            ->with(self::isInstanceOf(SendDownloadLinkMessage::class))
            ->willReturn(new Envelope(new \stdClass()));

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
            ->with($reportId, ReportStatus::SCHEDULED)
            ->willThrowException($exception);

        $this->service
            ->expects(self::never())
            ->method('generate');

        $this->bus
            ->expects(self::never())
            ->method('dispatch');

        $this->logger
            ->expects(self::once())
            ->method('error')
            ->with($exception);

        $handler($message);
    }

    private function createMessage(int $reportId = 1): GenerateMessage
    {
        return new GenerateMessage($reportId);
    }

    private function createHandler(): GenerateHandler
    {
        return new GenerateHandler(
            $this->reportProvider,
            $this->service,
            $this->bus,
            $this->logger
        );
    }
}
