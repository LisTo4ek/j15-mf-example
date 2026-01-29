<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service;

use App\Domain\Dto\NextStepDto;
use App\Entity\CheckoutCharge;
use App\Service\Log\ExceptionLogger;
use App\Service\NextStep\NextStepChargeContentService;
use App\Service\NextStep\NextStepChargeService;

class NextStepService
{
    public function __construct(
        private readonly NextStepChargeContentService $contentService,
        private readonly NextStepChargeService $nextStepChargeService,
        private readonly ExceptionLogger $logger,
    ) {
    }

    public function registerNextStep(
        CheckoutCharge $charge,
        NextStepDto $dto,
    ): ?string {
        try {
            $contentId = $this->contentService->save(
                $charge->getId(),
                $dto->method,
                $dto->content,
            );

            $this->nextStepChargeService->save($charge, $contentId);
        } catch (\Throwable $e) {
            $this->logger->error($e);
            $contentId = null;
        }

        return $contentId;
    }
}
