<?php

declare(strict_types=1);

namespace App\Domain\Report\Service;

use App\Domain\Report\Processor\ReportProcessor;
use App\Entity\Enum\ReportStatus;
use App\Entity\Report;
use App\Service\MailService\Dto\SendReportDto;
use App\Service\MailService\MailService;

class ReportDownloadLinkService
{
    public function __construct(
        private readonly ReportDownloadLinkGenerator $linkGenerator,
        private readonly ReportProcessor $reportProcessor,
        private readonly MailService $mailService,
        private readonly ReportStorageService $reportStorageService,
    ) {
    }

    /**
     * @throws \Throwable
     */
    public function sendPublicDownloadLink(Report $report): void
    {
        try {
            $privateLink = $this->reportStorageService->getPrivateDownloadLink($report->getCode());
            $publicLink = $this->linkGenerator->generate($report);
            $this->send($report, $publicLink);
            $this->reportProcessor->linkSent($report, $privateLink);
        } catch (\Throwable $e) {
            $this->reportProcessor->fail($report, $e->getMessage());

            throw $e;
        }
    }

    public function getPrivateDownloadLink(Report $report): string
    {
        $link = $report->getDownloadLink();
        if ($link === null) {
            throw new \RuntimeException('Download link is not generated');
        }

        if ($report->getStatus() !== ReportStatus::DOWNLOADED) {
            $this->reportProcessor->downloaded($report);
        }

        return $link;
    }

    /**
     * @throws \Exception
     */
    private function send(Report $report, string $link): void
    {
        $dto = SendReportDto::create(
            $report->getType()->value,
            $link,
            $report->getUser()->getName(),
            $report->getUser()->getEmail(),
        );

        $this->mailService->sendReport($dto);
    }
}
