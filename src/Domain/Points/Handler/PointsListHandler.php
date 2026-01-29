<?php

declare(strict_types=1);

namespace App\Domain\Points\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Points\Message\PointsGetListMessage;
use App\Repository\Points\PointsRepository;
use App\Repository\Points\Query\PointsDoctrineMutator;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class PointsListHandler
{
    public function __construct(
        private PointsRepository $repository,
    ) {
    }

    public function __invoke(PointsGetListMessage $message): HandlerResultDto
    {
        try {
            $paginator = $this->repository->paginate(
                $this->applyFilter($message),
                $message->offset,
                $message->limit
            );
        } catch (\Throwable) {
            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }

        return HandlerResultDto::create(ResultStatus::OK, $paginator);
    }

    private function applyFilter(
        PointsGetListMessage $message,
    ): PointsDoctrineMutator {
        $mutator = $this->repository->buildMutator()
            ->orderBy($message->sortBy, (bool) $message->sortDir);

        if ($message->active !== null) {
            $mutator = $mutator->withActive((bool) $message->active);
        }

        return $mutator;
    }
}
