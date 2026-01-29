<?php

declare(strict_types=1);

namespace App\Domain\Refund\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Refund\Builder\RefundFilterBuilder;
use App\Domain\Refund\Message\RefundGetListMessage;
use App\Repository\Refund\Query\RefundDoctrineMutator;
use App\Repository\Refund\RefundRepository;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RefundListHandler
{
    public function __construct(
        private RefundRepository $repository,
        private ExceptionLogger $logger
    ) {
    }

    public function __invoke(RefundGetListMessage $message): HandlerResultDto
    {
        try {
            $mutator = $this->applyFilter($message, $this->repository->buildMutator());

            $paginator = $this->repository->paginate($mutator, $message->offset, $message->limit);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }

        return HandlerResultDto::create(ResultStatus::OK, $paginator);
    }

    private function applyFilter(
        RefundGetListMessage $message,
        RefundDoctrineMutator $mutator
    ): RefundDoctrineMutator {
        return RefundFilterBuilder::create($mutator)
            ->applyIdsFilter($message->ids)
            ->applyStatusesFilter($message->statuses)
            ->applyDateFromFilter($message->dateFrom)
            ->applyDateToFilter($message->dateTo)
            ->applyExternalIdFilter($message->externalId)
            ->applyCustomerIdFilter($message->customerId)
            ->applySortBy($message->sortBy, $message->sortDir)
            ->getResult();
    }
}
