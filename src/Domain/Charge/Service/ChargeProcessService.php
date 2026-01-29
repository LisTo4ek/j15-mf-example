<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service;

use App\Domain\Dto\ChargeDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Transaction;
use Doctrine\Common\Collections\Collection;

class ChargeProcessService
{
    public function __construct(
        private readonly TransactionBuilder $transactionBuilder,
    ) {
    }

    /**
     * Process/sync found on provider side transactions.
     */
    public function process(
        CheckoutCharge $charge,
        ChargeDto $result,
        bool $skipUnknownTransactions = true,
        bool $auto = false,
    ): void {
        if ($result->notFound) {
            $this->processNotFound($charge);

            return;
        }

        foreach ($result->transactions as $dto) {
            $this->processTransaction($charge, $dto, $auto);
        }

        if ($skipUnknownTransactions) {
            $this->skipUnknownTransactions($charge, $result);
        }
    }

    private function processNotFound(CheckoutCharge $charge): void
    {
        foreach ($charge->getTransactions() as $transaction) {
            $this->transactionBuilder->skipTransaction($transaction);
        }
    }

    private function skipUnknownTransactions(
        CheckoutCharge $charge,
        ChargeDto $result,
    ): void {
        foreach ($charge->getTransactions() as $transaction) {
            if ($transaction->getStatus()->isPending() || $transaction->getStatus()->isIncomplete()) {
                if (!$this->existTransaction($transaction, $result->transactions)) {
                    $this->transactionBuilder->skipTransaction($transaction);
                }
            }
        }
    }

    private function processTransaction(CheckoutCharge $charge, TransactionDto $dto, bool $auto): void
    {
        $transactions = $this->findExactTransactions($charge, $dto);
        if ($transactions->isEmpty()) {
            // We don't have such transaction. Create it.
            $this->transactionBuilder->createTransaction($charge, $charge->getProvider(), $dto, $auto);
        } else {
            // We have such transaction. Skip all previous and update last one.
            /** @var Transaction $found */
            $found = $transactions->last();
            foreach ($transactions as $transaction) {
                if ($transaction !== $found) {
                    $this->transactionBuilder->skipTransaction($transaction);
                }
            }

            $this->transactionBuilder->updateTransaction($found, $dto);
        }
    }

    /**
     * @return Collection<int, Transaction>
     */
    private function findExactTransactions(
        CheckoutCharge $charge,
        TransactionDto $dto,
    ): Collection {
        return $charge->getTransactions()->filter(
            static fn (Transaction $t): bool => $t->getType() === $dto->type
                && $t->getProvider() === $charge->getProvider()
                && $t->getProviderRefId() === $dto->providerRefId
        );
    }

    /**
     * @param array<TransactionDto> $providerTransactions
     */
    private function existTransaction(Transaction $transaction, array $providerTransactions): bool
    {
        foreach ($providerTransactions as $dto) {
            if ($dto->type === $transaction->getType() && $dto->providerRefId === $transaction->getProviderRefId()) {
                return true;
            }
        }

        return false;
    }
}
