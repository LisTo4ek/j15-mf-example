<?php

declare(strict_types=1);

namespace App\Domain\Refund\Handler;

use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Refund\Message\RefundApplyMessage;
use App\Domain\Refund\Processor\RefundProcessor;
use App\Domain\Refund\Service\RefundApplyService;
use App\Domain\Refund\Service\RefundStatusService;
use App\Domain\Transaction\Processor\Command\CreateCommand;
use App\Domain\Transaction\Processor\TransactionProcessor;
use App\Entity\Enum\RefundStatus;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RefundApplyHandler
{
    public function __construct(
        private RefundApplyService $applyService,
        private RefundProcessor $processor,
        private ExceptionLogger $logger,
        private TransactionProcessor $transactionProcessor,
        private ChargeUpdateService $chargeUpdateService,
    ) {
    }

    public function __invoke(RefundApplyMessage $message): HandlerResultDto
    {
        $refund = $message->refund;

        try {
            $dto = $this->applyService->apply($refund);
            if (!$dto) {
                return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR, $refund);
            }

            $refund->setStatus(RefundStatusService::matchStatus($dto->status));
            if ($dto->providerRefId) {
                $refund->setProviderRefId($dto->providerRefId);
            }
            if ($dto->providerTransactionId) {
                $refund->setProviderTransactionId($dto->providerTransactionId);
            }

            // TODO: temp hack.
            $transactionStatus = match ($refund->getStatus()) {
                RefundStatus::CREATED => TransactionStatus::CREATED,
                RefundStatus::CANCELED, RefundStatus::FAILED => TransactionStatus::FAILED,
                RefundStatus::PENDING => TransactionStatus::PENDING,
                RefundStatus::OK => TransactionStatus::SUCCESS,
            };
            $command = new CreateCommand(
                charge: $refund->getCheckoutCharge(),
                type: TransactionType::REFUND,
                amount: $refund->getAmount(),
                provider: $refund->getProvider(),
                status: $transactionStatus,
                providerRefId: $dto->providerRefId,
                declineReason: $dto->declineReason,
                processedAt: $dto->created ?? $refund->getUpdatedAt(),
                auto: false,
            );
            $this->transactionProcessor->create(
                $command
            );

            $this->processor->update($refund);

            $this->chargeUpdateService->updateCharge($refund->getCheckoutCharge());

            return HandlerResultDto::ok($refund);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }
}
