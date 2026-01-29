<?php

declare(strict_types=1);

namespace App\Domain\PointsCard\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\PointsCard\Builder\PointsCardBuilder;
use App\Domain\PointsCard\Message\PointsCardCreateMessage;
use App\Domain\PointsCard\Processor\PointsCardProcessor;
use App\Domain\PointsCard\Service\PointsCardDuplicateService;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class PointsCardCreateHandler
{
    public function __construct(
        private PointsCardDuplicateService $duplicateService,
        private PointsCardProcessor $processor,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(PointsCardCreateMessage $message): HandlerResultDto
    {
        try {
            $duplicate = $this->duplicateService->findDuplicate($message->points, $message->title);

            if ($duplicate !== null) {
                return HandlerResultDto::create(
                    ResultStatus::VALIDATION_ERROR,
                    null,
                    "title: Points card with title {$message->title} already exist." . PHP_EOL
                );
            }

            $pointsCard = PointsCardBuilder::create($message)
                ->getResult();

            $this->processor->create($pointsCard);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }

        return HandlerResultDto::ok($pointsCard);
    }
}
