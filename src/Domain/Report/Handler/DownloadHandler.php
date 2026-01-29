<?php

declare(strict_types=1);

namespace App\Domain\Report\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Report\Message\DownloadMessage;
use App\Domain\Report\Service\ReportDownloadLinkService;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DownloadHandler
{
    public function __construct(
        private ReportDownloadLinkService $service,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(DownloadMessage $message): HandlerResultDto
    {
        try {
            $link = $this->service->getPrivateDownloadLink($message->report);

            return HandlerResultDto::ok($link);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }
}
