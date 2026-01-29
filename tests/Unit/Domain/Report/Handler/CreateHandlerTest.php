<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Report\Handler;

use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Report\Builder\ReportBuilder;
use App\Domain\Report\Dto\ParametersDtoInterface;
use App\Domain\Report\Exception\ReportRuntimeException;
use App\Domain\Report\Handler\CreateHandler;
use App\Domain\Report\Message\CreateMessage;
use App\Domain\Report\Message\GenerateMessage;
use App\Domain\Report\Processor\ReportProcessor;
use App\Entity\Enum\ReportType;
use App\Entity\Report;
use App\Entity\ReportUser;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

class CreateHandlerTest extends TestCase
{
    private ReportBuilder|MockObject|null $reportBuilder = null;
    private ReportProcessor|MockObject|null $processor = null;
    private MessageBusInterface|MockObject|null $bus = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->reportBuilder = $this->createMock(ReportBuilder::class);
        $this->processor = $this->createMock(ReportProcessor::class);
        $this->bus = $this->createMock(MessageBusInterface::class);
        $this->logger = $this->createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->reportBuilder = null;
        $this->processor = null;
        $this->bus = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    public function testInvoke(): void
    {
        $message = $this->createMessage();
        $handler = $this->createHandler();

        $report = $this->createMock(Report::class);
        $report->method('getId')->willReturn(1);

        $this->reportBuilder
            ->expects(self::once())
            ->method('build')
            ->with($message->reportType, $message->user, $message->parameters)
            ->willReturn($report);

        $this->processor
            ->expects(self::once())
            ->method('create')
            ->with($report);

        $this->bus
            ->expects(self::once())
            ->method('dispatch')
            ->with(self::isInstanceOf(GenerateMessage::class))
            ->willReturn(new Envelope(new \stdClass()));

        $this->logger
            ->expects(self::never())
            ->method('error');

        $result = $handler($message);

        self::assertTrue($result->isOk());
        self::assertSame($report, $result->getObject());
    }

    /**
     * @throws Exception
     */
    public function testInvokeWhenExceptionThrows(): void
    {
        $message = $this->createMessage();
        $handler = $this->createHandler();

        $exception = new ReportRuntimeException();

        $this->reportBuilder
            ->expects(self::once())
            ->method('build')
            ->with($message->reportType, $message->user, $message->parameters)
            ->willThrowException($exception);

        $this->processor
            ->expects(self::never())
            ->method('create');

        $this->bus
            ->expects(self::never())
            ->method('dispatch');

        $this->logger
            ->expects(self::once())
            ->method('error')
            ->with($exception);

        $result = $handler($message);

        self::assertSame(ResultStatus::SYSTEM_ERROR, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    private function createMessage(): CreateMessage
    {
        $user = new ReportUser(
            'id',
            'name',
            'email',
        );

        $parameters = $this->createMock(ParametersDtoInterface::class);

        return new CreateMessage(
            ReportType::CHARGES,
            $user,
            $parameters,
        );
    }

    private function createHandler(): CreateHandler
    {
        return new CreateHandler(
            $this->reportBuilder,
            $this->processor,
            $this->bus,
            $this->logger
        );
    }
}
