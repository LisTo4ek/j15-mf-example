<?php

declare(strict_types=1);

namespace App\Domain\Report\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Report\Builder\ReportBuilder;
use App\Domain\Report\Message\CreateMessage;
use App\Domain\Report\Message\GenerateMessage;
use App\Domain\Report\Processor\ReportProcessor;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsMessageHandler]
final readonly class CreateHandler
{
    public function __construct(
        private ReportBuilder $reportBuilder,
        private ReportProcessor $processor,
        private MessageBusInterface $bus,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(CreateMessage $message): HandlerResultDto
    {
        try {
            $report = $this->reportBuilder->build(
                $message->reportType,
                $message->user,
                $message->parameters,
            );

            $this->processor->create($report);

            $this->bus->dispatch(new GenerateMessage($report->getId()));

            return HandlerResultDto::create(object: $report);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }
}
