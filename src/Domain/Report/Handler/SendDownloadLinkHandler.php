<?php

declare(strict_types=1);

namespace App\Domain\Report\Handler;

use App\Domain\Report\Message\SendDownloadLinkMessage;
use App\Domain\Report\Service\ReportDownloadLinkService;
use App\Domain\Report\Service\ReportProvider;
use App\Entity\Enum\ReportStatus;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class SendDownloadLinkHandler
{
    public function __construct(
        private ReportProvider $reportProvider,
        private ReportDownloadLinkService $service,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(SendDownloadLinkMessage $message): void
    {
        try {
            $report = $this->reportProvider->getReport($message->reportId, ReportStatus::GENERATED);
            $this->service->sendPublicDownloadLink($report);
        } catch (\Throwable $e) {
            $this->logger->error($e, [
                'reportId' => $message->reportId,
            ]);
        }
    }
}
