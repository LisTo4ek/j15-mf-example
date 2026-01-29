<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Handler;

use App\Domain\Checkout\Builder\CheckoutFilterBuilder;
use App\Domain\Checkout\Message\CheckoutGetListMessage;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Repository\Checkout\CheckoutRepository;
use App\Repository\Checkout\Query\CheckoutDoctrineMutator;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CheckoutListHandler
{
    public function __construct(
        private CheckoutRepository $repository,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(CheckoutGetListMessage $message): HandlerResultDto
    {
        try {
            $mutator = $this->applyFilter($message, $this->repository->buildMutator());
            $paginator = $this->repository->paginate($mutator, $message->offset, $message->limit);

            return HandlerResultDto::create(ResultStatus::OK, $paginator);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }

    private function applyFilter(
        CheckoutGetListMessage $message,
        CheckoutDoctrineMutator $mutator,
    ): CheckoutDoctrineMutator {
        return CheckoutFilterBuilder::create($mutator)
            ->applyIdsFilter($message->ids)
            ->applyStatusesFilter($message->statuses)
            ->applyDateFromFilter($message->createdFrom ?? $message->dateFrom)
            ->applyDateToFilter($message->createdTo ?? $message->dateTo)
            ->applyExternalIdFilter($message->refId ?? $message->externalId)
            ->applyCustomerIdFilter($message->customerExternalId ?? $message->customerId)
            ->applyProvidersFilter($message->providers)
            ->applyCurrencyFilter($message->currency)
            ->applyPaymentOptionsFilter($message->paymentOptions)
            ->applyFlowTypeFilter($message->flowType)
            ->applySearchFilter($message->search)
            ->applySortBy($message->sortBy, $message->sortDir)
            ->getResult();
    }
}
