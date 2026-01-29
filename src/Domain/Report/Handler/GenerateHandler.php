<?php

declare(strict_types=1);

namespace App\Domain\Report\Handler;

use App\Domain\Report\Message\GenerateMessage;
use App\Domain\Report\Message\SendDownloadLinkMessage;
use App\Domain\Report\Service\ReportGenerateService;
use App\Domain\Report\Service\ReportProvider;
use App\Entity\Enum\ReportStatus;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsMessageHandler]
final readonly class GenerateHandler
{
    public function __construct(
        private ReportProvider $reportProvider,
        private ReportGenerateService $service,
        private MessageBusInterface $bus,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(GenerateMessage $message): void
    {
        try {
            $report = $this->reportProvider->getReport($message->reportId, ReportStatus::SCHEDULED);

            $this->service->generate($report);

            $this->bus->dispatch(new SendDownloadLinkMessage($message->reportId));
        } catch (\Throwable $e) {
            $this->logger->error($e, [
                'reportId' => $message->reportId,
            ]);
        }
    }
}
