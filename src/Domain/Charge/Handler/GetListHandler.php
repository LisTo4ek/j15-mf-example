<?php

declare(strict_types=1);

namespace App\Domain\Charge\Handler;

use App\Domain\Charge\Message\GetListMessage;
use App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder\CheckoutChargeFilterBuilder;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetListHandler
{
    public function __construct(
        private CheckoutChargeRepository $repository,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(GetListMessage $message): HandlerResultDto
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
        GetListMessage $message,
        CheckoutChargeDoctrineMutator $mutator,
    ): CheckoutChargeDoctrineMutator {
        return CheckoutChargeFilterBuilder::buildDefaultFilter($mutator, $message->filter)
            ->applySortBy($message->sortBy, $message->sortDir)
            ->getResult();
    }
}
