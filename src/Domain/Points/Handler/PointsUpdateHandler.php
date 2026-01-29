<?php

declare(strict_types=1);

namespace App\Domain\Points\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Points\Builder\PointsBuilder;
use App\Domain\Points\Message\PointsUpdateMessage;
use App\Domain\Points\Processor\PointsProcessor;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[AsMessageHandler]
final readonly class PointsUpdateHandler
{
    public function __construct(
        private PointsProcessor $processor,
        private ValidatorInterface $validator,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(PointsUpdateMessage $message): HandlerResultDto
    {
        $points = $message->points;
        try {
            $points = PointsBuilder::update($points, $message)
                ->getResult();

            $violations = $this->validator->validate($points);

            if ($violations->count() > 0) {
                return $this->processViolations($violations);
            }

            $this->processor->update($points);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }

        return HandlerResultDto::ok($points);
    }

    private function processViolations(ConstraintViolationListInterface $violations): HandlerResultDto
    {
        return HandlerResultDto::create(
            ResultStatus::VALIDATION_ERROR,
            null,
            $this->processViolationMessage($violations)
        );
    }

    private function processViolationMessage(ConstraintViolationListInterface $violations): string
    {
        $message = '';
        foreach ($violations as $violation) {
            $message .= $violation->getPropertyPath() . ':' . $violation->getMessage() . PHP_EOL;
        }

        return $message;
    }
}
