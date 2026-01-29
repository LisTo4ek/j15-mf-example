<?php

declare(strict_types=1);

namespace App\Domain\ProviderWebhook\Service;

use App\Domain\Charge\Message\AsyncCheckStatusMessage;
use App\Domain\Charge\Service\CheckStatus\CheckStatusService;
use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\ObjectType;
use App\Entity\Enum\Provider;
use App\Entity\Transaction;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\Transaction\TransactionRepository;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class NotificationProcessor
{
    private const string NS_CHARGE_CHECK_ID = 'ps-np-charge-%d';
    private const int LOCK_TTL = 60; // 1 minute

    public function __construct(
        private readonly CheckoutChargeRepository $chargeRepository,
        private readonly TransactionRepository $transactionRepository,
        private readonly CheckStatusService $checkStatusService,
        private readonly MessageBusInterface $bus,
        private readonly LockFactory $lockFactory,
    ) {
    }

    /**
     * @throws ExceptionInterface
     */
    public function process(Provider $provider, ProviderWebhookDto $dto, bool $async): ?CheckoutCharge
    {
        $charge = null;
        $transaction = null;
        switch ($dto->objectType) {
            case ObjectType::CHARGE:
                $charge = $this->getCheckoutCharge(
                    $provider,
                    $dto->externalId,
                    $dto->transactionId,
                );
                $transaction = $charge?->getTransactions()->last() ?: null;
                break;
            case ObjectType::TRANSACTION:
                $transaction = $this->getTransaction(
                    $provider,
                    $dto->externalId,
                );
                $charge = $transaction?->getCharge();
                break;
        }

        if (!$charge) {
            return null;
        }

        if ($dto->cancelledByUser) {
            $transaction?->setCancelled(true);
        }

        $key = \sprintf(self::NS_CHARGE_CHECK_ID, $charge->getId());
        $lock = $this->lockFactory->createLock($key, self::LOCK_TTL, false);
        if ($lock->acquire()) {
            $this->doCheckStatus($charge, $async);
        }

        return $charge;
    }

    /**
     * @throws ExceptionInterface
     */
    private function doCheckStatus(CheckoutCharge $charge, bool $async): void
    {
        if ($async) {
            $this->bus->dispatch(AsyncCheckStatusMessage::create($charge->getId(), true));
        } else {
            $this->checkStatusService->checkStatus($charge, false);
        }
    }

    private function getCheckoutCharge(
        Provider $provider,
        ?string $externalId,
        ?string $transactionId,
    ): ?CheckoutCharge {
        $mutator = $this->chargeRepository->buildMutator()
            ->withProvider($provider)
            ->orderBy('id', true)
            ->limit(1);

        if ($externalId) {
            $mutator = $mutator->withProviderRefId($externalId);
        } elseif ($transactionId) {
            $mutator = $mutator->withProviderTransactionId($transactionId);
        } else {
            return null;
        }

        try {
            return $this->chargeRepository->fetchOne($mutator);
        } catch (\Throwable) {
            return null;
        }
    }

    private function getTransaction(
        Provider $provider,
        ?string $providerRefId,
    ): ?Transaction {
        $mutator = $this->transactionRepository->buildMutator()
            ->withProvider($provider)
            ->withProviderRefId($providerRefId)
            ->orderBy('id', true)
            ->limit(1);

        try {
            return $this->transactionRepository->fetchOne($mutator);
        } catch (\Throwable) {
            return null;
        }
    }
}
