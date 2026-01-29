<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service;

use App\Domain\Dto\TransactionDto;
use App\Domain\Transaction\Processor\Command\CreateCommand;
use App\Domain\Transaction\Processor\Command\UpdateCommand;
use App\Domain\Transaction\Processor\TransactionProcessor;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Transaction;

class TransactionBuilder
{
    private const int INCOMPLETE_FLUSH_TIMEOUT = 3600; // 1 hour

    public function __construct(
        private readonly TransactionProcessor $transactionProcessor,
    ) {
    }

    public function createTransaction(
        CheckoutCharge $charge,
        Provider $provider,
        TransactionDto $dto,
        bool $auto,
    ): Transaction {
        if ($dto->providerRefId) {
            $transaction = $charge->findProviderTransaction($dto->type, $dto->providerRefId);
            if ($transaction) {
                $this->updateTransaction($transaction, $dto);

                return $transaction;
            }
        }

        $command = new CreateCommand(
            charge: $charge,
            type: $dto->type,
            amount: $dto->amount ?? $charge->getAmount(),
            provider: $provider,
            status: $dto->status,
            providerRefId: $dto->providerRefId,
            declineReason: $dto->declineReason,
            processedAt: $dto->processedAt ?? new \DateTimeImmutable(),
            auto: $auto,
        );

        return $this->transactionProcessor->create($command);
    }

    public function updateTransaction(Transaction $transaction, TransactionDto $dto): void
    {
        if ($transaction->isCancelled() && !$dto->status->isSuccess()) {
            $status = TransactionStatus::FAILED;
            $declineReason = 'Cancelled';
        } elseif ($dto->status->isIncomplete()) {
            $incompleteMaxTimestamp = $transaction->getCreatedAt()->getTimestamp() + self::INCOMPLETE_FLUSH_TIMEOUT;
            if (\time() > $incompleteMaxTimestamp) {
                $status = TransactionStatus::FAILED;
                $declineReason = 'Incomplete for too long';
            }
        }

        $command = new UpdateCommand(
            status: $status ?? $dto->status,
            providerRefId: $dto->providerRefId,
            declineReason: $declineReason ?? $dto->declineReason,
            processedAt: $dto->processedAt,
            amount: $dto->amount,
        );

        $this->transactionProcessor->update($transaction, $command);
    }

    public function skipTransaction(Transaction $transaction): void
    {
        $this->transactionProcessor->skip($transaction);
    }
}
