<?php

declare(strict_types=1);

namespace App\Service\NextStep;

use App\Repository\NextStep\NextStepCheckoutChargeContentRepository;
use App\Service\NextStep\Dto\NextStepDto;
use Symfony\Component\Uid\Uuid;

class NextStepChargeContentService
{
    public function __construct(
        private readonly NextStepCheckoutChargeContentRepository $repository
    ) {
    }

    public function find(string $contentId): ?NextStepDto
    {
        return $this->repository->find($contentId);
    }

    /**
     * @throws \RedisException
     */
    public function save(int $chargeId, string $method, string $content): string
    {
        $contentId = Uuid::v4()->toRfc4122();

        $dto = NextStepDto::create($contentId, $chargeId, $method, $content, 0);

        $this->repository->save($dto);

        return $contentId;
    }

    public function markUsed(NextStepDto $nextStepDto): void
    {
        $dto = NextStepDto::create(
            $nextStepDto->requestId,
            $nextStepDto->chargeId,
            $nextStepDto->method,
            $nextStepDto->content,
            1
        );

        $this->repository->save($dto);
    }
}
