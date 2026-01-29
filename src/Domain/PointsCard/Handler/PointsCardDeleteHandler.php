<?php

declare(strict_types=1);

namespace App\Domain\PointsCard\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\PointsCard\Message\PointsCardDeleteMessage;
use App\Domain\PointsCard\Processor\PointsCardProcessor;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class PointsCardDeleteHandler
{
    public function __construct(
        private PointsCardProcessor $processor,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(PointsCardDeleteMessage $message): HandlerResultDto
    {
        try {
            $this->processor->delete($message->pointsCard);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }

        return HandlerResultDto::ok();
    }
}
