<?php

declare(strict_types=1);

namespace App\Domain\Charge\Handler;

use App\Domain\Charge\Message\GetTotalsMessage;
use App\Domain\Checkout\Builder\CheckoutChargeFilterBuilder\CheckoutChargeFilterBuilder;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetTotalsHandler
{
    public function __construct(
        private CheckoutChargeRepository $repository,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(GetTotalsMessage $message): HandlerResultDto
    {
        try {
            $mutator = $this->applyFilter($message, $this->repository->buildMutator());

            return HandlerResultDto::create(ResultStatus::OK, $mutator);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }

    private function applyFilter(
        GetTotalsMessage $message,
        CheckoutChargeDoctrineMutator $mutator,
    ): CheckoutChargeDoctrineMutator {
        return CheckoutChargeFilterBuilder::buildDefaultFilter($mutator, $message->filter)
            ->withTotals()
            ->getResult();
    }
}
