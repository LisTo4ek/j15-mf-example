<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service;

use App\Domain\Helper\Comparator;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\ThreeDSecureStatus;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;

class ChargeCommonDataService
{
    public function setupCommonData(CheckoutCharge $charge): bool
    {
        $capturedAmount = $this->getCapturedAmount($charge);
        $providerRefId = $this->getProviderReferenceId($charge);
        $providerVoidRefId = $this->getProviderVoidReferenceId($charge);
        $declineReason = $this->getDeclineReason($charge);
        $authorizedAt = $this->getAuthorizedAt($charge);
        $capturedAt = $this->getCapturedAt($charge);

        $changed = Comparator::different($charge->getCapturedAmount(), $capturedAmount)
            || Comparator::different($charge->getProviderRefId(), $providerRefId)
            || Comparator::different($charge->getProviderVoidRefId(), $providerVoidRefId)
            || Comparator::different($charge->getDeclineReason(), $declineReason)
            || Comparator::different($charge->getAuthorizedAt(), $authorizedAt)
            || Comparator::different($charge->getCapturedAt(), $capturedAt);

        $charge->setCapturedAmount($capturedAmount);
        $charge->setProviderRefId($providerRefId);
        $charge->setProviderVoidRefId($providerVoidRefId);
        $charge->setDeclineReason($declineReason);
        $charge->setAuthorizedAt($authorizedAt);
        $charge->setCapturedAt($capturedAt);

        return $changed;
    }

    public function setupThreeDSecure(CheckoutCharge $charge, ?ThreeDSecureStatus $status, bool $nextStep): bool
    {
        $threeDSecureStatus = $status ?? $charge->getStatus3ds();
        $changed = Comparator::different($charge->getStatus3ds(), $threeDSecureStatus);
        $charge->setStatus3ds($threeDSecureStatus);

        if ($charge->getCheck3ds() !== true && ($status || $nextStep)) {
            $check3d = $threeDSecureStatus?->isAuthenticated() || $nextStep;
            $changed = Comparator::different($charge->getCheck3ds(), $check3d) || $changed;
            $charge->setCheck3ds($check3d);
        }

        return $changed;
    }

    private function getCapturedAmount(CheckoutCharge $charge): float
    {
        $capturedAmount = $charge->getTransactions()
            ->withType(TransactionType::CAPTURE)
            ->withStatus(TransactionStatus::SUCCESS)
            ->getAmount();

        $refundedAmount = $charge->getTransactions()
            ->withType(TransactionType::REFUND)
            ->withStatus(TransactionStatus::SUCCESS)
            ->getAmount();

        $voidedAmount = $charge->getTransactions()
            ->withType(TransactionType::VOID_CAPTURE)
            ->withStatus(TransactionStatus::SUCCESS)
            ->getAmount();

        return \max($capturedAmount - $refundedAmount - $voidedAmount, 0.0);
    }

    private function getProviderReferenceId(CheckoutCharge $charge): ?string
    {
        $authorization = $charge->findTransaction(TransactionType::AUTHORIZATION);
        $authentication = $charge->findTransaction(TransactionType::AUTHENTICATION);
        $capture = $charge->findSuccessTransaction(TransactionType::CAPTURE);
        $captureAny = $charge->findTransaction(TransactionType::CAPTURE);

        return $authorization?->getProviderRefId()
            ?? $authentication?->getProviderRefId()
            ?? $capture?->getProviderRefId()
            ?? $captureAny?->getProviderRefId();
    }

    private function getProviderVoidReferenceId(CheckoutCharge $charge): ?string
    {
        $void = $charge->findTransaction(TransactionType::VOID);

        return $void?->getProviderRefId();
    }

    private function getDeclineReason(CheckoutCharge $charge): ?string
    {
        return $charge->findLastTransactionWithDeclineReason()?->getDeclineReason();
    }

    private function getAuthorizedAt(CheckoutCharge $charge): ?\DateTimeImmutable
    {
        $authorization = $charge->findSuccessTransaction(TransactionType::AUTHORIZATION);

        return $authorization?->getProcessedAt();
    }

    private function getCapturedAt(CheckoutCharge $charge): ?\DateTimeImmutable
    {
        $capture = $charge->findSuccessTransaction(TransactionType::CAPTURE);

        return $capture?->getProcessedAt();
    }
}
