<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service;

use App\Domain\Helper\Money;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;

class ChargeStatusService
{
    public function determine(CheckoutCharge $charge): CheckoutChargeStatus
    {
        // The order is important.
        return $this->determineCanceled($charge)
            ?? $this->determineCreated($charge)
            ?? $this->determinePending($charge)
            ?? $this->determineAutoVoided($charge)
            ?? $this->determineVoided($charge)
            ?? $this->determineRefunded($charge)
            ?? $this->determineOk($charge)
            ?? $this->determineAuthorized($charge)
            ?? $this->determineFailed($charge)
            ?? CheckoutChargeStatus::PENDING;
    }

    private function determineCanceled(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        return $charge->getStatus() === CheckoutChargeStatus::CANCELED ? CheckoutChargeStatus::CANCELED : null;
    }

    private function determineCreated(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        $hasOnlyCreated = $charge->getTransactions()->forAll(
            static fn($key, Transaction $transaction): bool => $transaction->getStatus()->isCreated()
        );

        return $hasOnlyCreated ||
            $charge->getTransactions()->count() === 0 ? CheckoutChargeStatus::CREATED : null;
    }

    private function determinePending(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        $existPending = $charge->getTransactions()->exists(
            static fn($key, Transaction $transaction): bool => $transaction->getStatus()->isPending()
                || $transaction->getStatus()->isIncomplete()
        );

        return $existPending ? CheckoutChargeStatus::PENDING : null;
    }

    private function determineAutoVoided(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        if (!$charge->isRisky()) {
            return null;
        }

        $existVoid = $charge->getTransactions()->exists(
            static fn($key, Transaction $transaction): bool => $transaction->getType()->anyVoid()
                && $transaction->getStatus()->isSuccess()
        );

        return $existVoid ? CheckoutChargeStatus::AUTO_VOIDED : null;
    }

    private function determineVoided(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        $existVoid = $charge->getTransactions()->exists(
            static fn($key, Transaction $transaction): bool => $transaction->getType()->anyVoid()
                && $transaction->getStatus()->isSuccess()
        );

        return $existVoid ? CheckoutChargeStatus::VOIDED : null;
    }

    private function determineRefunded(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        $refundAmount = $charge->getTransactions()
            ->withType(TransactionType::REFUND)
            ->withStatus(TransactionStatus::SUCCESS)
            ->getAmount();

        $refundAmount = Money::toInt($refundAmount);
        if ($refundAmount === 0) {
            return null;
        }

        $chargeAmount = Money::toInt($charge->getAmount());

        return $refundAmount >= $chargeAmount
            ? CheckoutChargeStatus::REFUNDED
            : CheckoutChargeStatus::PARTIALLY_REFUNDED;
    }

    private function determineOk(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        $transaction = $charge->findSuccessTransaction(TransactionType::CAPTURE);

        return $transaction
            ? $transaction->isAuto() ? CheckoutChargeStatus::AUTO_CAPTURED : CheckoutChargeStatus::OK
            : null;
    }

    private function determineAuthorized(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        $transaction = $charge->findSuccessTransaction(TransactionType::AUTHORIZATION);

        return $transaction ? CheckoutChargeStatus::AUTHORIZED : null;
    }

    private function determineFailed(CheckoutCharge $charge): ?CheckoutChargeStatus
    {
        // All FAILED transactions.
        $allFailed = $charge->getTransactions()->forAll(
            static fn($key, Transaction $transaction): bool => $transaction->getStatus()->isFailed()
        );

        if ($allFailed) {
            return CheckoutChargeStatus::FAILED;
        }

        // Authentication - OK, Authorization - FAILED.
        $dontHaveAnythingExceptAuth = $charge->getTransactions()->forAll(
            static fn($key, Transaction $transaction): bool => $transaction->getType()->isAuthentication()
                || $transaction->getType()->isAuthorization()
        );
        $lastAuthorization = $charge->findTransaction(TransactionType::AUTHORIZATION);
        if ($dontHaveAnythingExceptAuth && $lastAuthorization?->getStatus()->isFailed()) {
            return CheckoutChargeStatus::FAILED;
        }

        return null;
    }
}
