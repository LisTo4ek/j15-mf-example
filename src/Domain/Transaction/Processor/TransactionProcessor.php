<?php

declare(strict_types=1);

namespace App\Domain\Transaction\Processor;

use App\Domain\Common\Processor\AbstractProcessor;
use App\Domain\Transaction\Processor\Command\CreateCommand;
use App\Domain\Transaction\Processor\Command\UpdateCommand;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Transaction;

class TransactionProcessor extends AbstractProcessor
{
    public function create(CreateCommand $command): Transaction
    {
        $transaction = new Transaction(
            $command->charge,
            $command->type,
            $command->amount,
            $command->provider,
        );

        $transaction->setStatus($command->status);
        $transaction->setProviderRefId($command->providerRefId ?: null);
        $transaction->setDeclineReason($command->declineReason ?: null);
        $transaction->setProcessedAt($command->processedAt);
        $transaction->setAuto($command->auto);

        $this->manager->persist($transaction);
        $this->manager->flush();

        return $transaction;
    }

    public function update(Transaction $transaction, UpdateCommand $command): void
    {
        $transaction->setStatus($command->status ?? $transaction->getStatus());
        $transaction->setProcessedAt($command->processedAt ?? $transaction->getProcessedAt());
        if ($command->providerRefId !== null) {
            $transaction->setProviderRefId($command->providerRefId ?: null);
        }
        if ($command->declineReason !== null) {
            $transaction->setDeclineReason($command->declineReason ?: $transaction->getDeclineReason());
        }
        if ($command->amount !== null) {
            $transaction->setAmount($command->amount);
        }

        $this->manager->flush();
    }

    public function failPendingOrIncomplete(Transaction $transaction): void
    {
        if ($transaction->getStatus()->isPending() || $transaction->getStatus()->isIncomplete()) {
            $transaction->setStatus(TransactionStatus::FAILED);
            $transaction->setDeclineReason('Manually failed');
            $transaction->setProcessedAt(new \DateTimeImmutable());

            $this->manager->flush();
        }
    }

    public function skip(Transaction $transaction): void
    {
        $transaction->setStatus(TransactionStatus::CREATED);
        $transaction->setProviderRefId(null);
        $transaction->setDeclineReason('Skipped');
        $transaction->setProcessedAt(null);

        $this->manager->flush();
    }
}
