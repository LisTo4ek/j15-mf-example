<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ProviderWebhook\Service;

use App\Domain\Charge\Message\AsyncCheckStatusMessage;
use App\Domain\Charge\Service\CheckStatus\CheckStatusService;
use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Service\NotificationProcessor;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\ObjectType;
use App\Entity\Enum\Provider;
use App\Entity\Transaction;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Repository\CheckoutCharge\Query\CheckoutChargeDoctrineMutator;
use App\Repository\Transaction\Query\TransactionDoctrineMutator;
use App\Repository\Transaction\TransactionRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\SharedLockInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

final class NotificationProcessorTest extends TestCase
{
    private CheckoutChargeRepository|MockObject|null $chargeRepository = null;
    private TransactionRepository|MockObject|null $transactionRepository = null;
    private CheckStatusService|MockObject|null $checkStatusService = null;
    private MessageBusInterface|MockObject|null $bus = null;
    private LockFactory|MockObject|null $lockFactory = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->chargeRepository = $this->createMock(CheckoutChargeRepository::class);
        $this->transactionRepository = $this->createMock(TransactionRepository::class);
        $this->checkStatusService = $this->createMock(CheckStatusService::class);
        $this->bus = $this->createMock(MessageBusInterface::class);
        $this->lockFactory = $this->createMock(LockFactory::class);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->chargeRepository = null;
        $this->transactionRepository = null;
        $this->checkStatusService = null;
        $this->bus = null;
        $this->lockFactory = null;
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testProcessWhenChargeNotFoundByExtIdWillDoNothing(): void
    {
        $provider = Provider::AMEX;
        $externalId = 'externalId';
        $transactionId = 'transactionId';
        $dto = ProviderWebhookDto::create(
            $externalId,
            $transactionId,
        );

        $mutator = $this->createMock(CheckoutChargeDoctrineMutator::class);
        $mutator->expects(self::once())
            ->method('withProvider')
            ->with($provider)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('orderBy')
            ->with('id', true)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('limit')
            ->with(1)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('withProviderRefId')
            ->with($externalId)
            ->willReturn($mutator);
        $mutator->expects(self::never())
            ->method('withProviderTransactionId');
        $this->chargeRepository
            ->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);
        $this->chargeRepository
            ->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn(null);

        $this->transactionRepository->expects(self::never())->method('buildMutator');
        $this->bus->expects(self::never())->method('dispatch');
        $this->lockFactory->expects(self::never())->method('createLock');
        $this->checkStatusService->expects(self::never())->method('checkStatus');

        $service = $this->createService();
        $result = $service->process($provider, $dto, false);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testProcessWhenChargeNotFoundByTransIdWillDoNothing(): void
    {
        $provider = Provider::AMEX;
        $externalId = null;
        $transactionId = 'transactionId';
        $dto = ProviderWebhookDto::create(
            $externalId,
            $transactionId,
        );

        $mutator = $this->createMock(CheckoutChargeDoctrineMutator::class);
        $mutator->expects(self::once())
            ->method('withProvider')
            ->with($provider)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('orderBy')
            ->with('id', true)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('limit')
            ->with(1)
            ->willReturn($mutator);
        $mutator->expects(self::never())
            ->method('withProviderRefId');
        $mutator->expects(self::once())
            ->method('withProviderTransactionId')
            ->with($transactionId)
            ->willReturn($mutator);
        $this->chargeRepository
            ->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);
        $this->chargeRepository
            ->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn(null);

        $this->transactionRepository->expects(self::never())->method('buildMutator');
        $this->bus->expects(self::never())->method('dispatch');
        $this->lockFactory->expects(self::never())->method('createLock');
        $this->checkStatusService->expects(self::never())->method('checkStatus');

        $service = $this->createService();
        $result = $service->process($provider, $dto, false);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testProcessWhenTransactionNotFoundWillDoNothing(): void
    {
        $provider = Provider::AMEX;
        $externalId = 'externalId';
        $dto = ProviderWebhookDto::create(
            $externalId,
            null,
            ObjectType::TRANSACTION,
        );

        $mutator = $this->createMock(TransactionDoctrineMutator::class);
        $mutator->expects(self::once())
            ->method('withProvider')
            ->with($provider)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('orderBy')
            ->with('id', true)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('limit')
            ->with(1)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('withProviderRefId')
            ->with($externalId)
            ->willReturn($mutator);
        $this->transactionRepository
            ->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);
        $this->transactionRepository
            ->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn(null);

        $this->chargeRepository->expects(self::never())->method('buildMutator');
        $this->bus->expects(self::never())->method('dispatch');
        $this->lockFactory->expects(self::never())->method('createLock');
        $this->checkStatusService->expects(self::never())->method('checkStatus');

        $service = $this->createService();
        $result = $service->process($provider, $dto, false);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testProcessWhenTransactionIsFoundAndCancelledByUserWillSetItAndCheckStatusCalled(): void
    {
        $chargeId = 1;
        $provider = Provider::AMEX;
        $externalId = 'externalId';
        $dto = ProviderWebhookDto::create(
            $externalId,
            null,
            ObjectType::TRANSACTION,
            true,
        );

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getId')
            ->willReturn($chargeId);
        $transaction = $this->createMock(Transaction::class);
        $transaction->method('getCharge')
            ->willReturn($charge);

        $mutator = $this->createMock(TransactionDoctrineMutator::class);
        $mutator->expects(self::once())
            ->method('withProvider')
            ->with($provider)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('orderBy')
            ->with('id', true)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('limit')
            ->with(1)
            ->willReturn($mutator);
        $mutator->expects(self::once())
            ->method('withProviderRefId')
            ->with($externalId)
            ->willReturn($mutator);
        $this->transactionRepository
            ->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);
        $this->transactionRepository
            ->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn($transaction);

        $transaction->expects(self::once())
            ->method('setCancelled')
            ->with(true);

        $lock = $this->createMock(SharedLockInterface::class);
        $lock->expects(self::once())
            ->method('acquire')
            ->willReturn(false);

        $this->chargeRepository->expects(self::never())->method('buildMutator');
        $this->bus->expects(self::never())->method('dispatch');
        $this->lockFactory->expects(self::once())
            ->method('createLock')
            ->willReturn($lock);
        $this->checkStatusService->expects(self::never())->method('checkStatus');

        $service = $this->createService();
        $result = $service->process($provider, $dto, false);

        self::assertSame($charge, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testProcessWhenLockAcquiredAndAsyncWillDoAsyncCheckStatus(): void
    {
        $chargeId = 1;
        $provider = Provider::AMEX;
        $externalId = 'externalId';
        $dto = ProviderWebhookDto::create(
            $externalId,
            null,
            ObjectType::TRANSACTION,
        );

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getId')
            ->willReturn($chargeId);
        $transaction = $this->createMock(Transaction::class);
        $transaction->method('getCharge')
            ->willReturn($charge);

        $mutator = $this->createMock(TransactionDoctrineMutator::class);
        $mutator
            ->method('withProvider')
            ->willReturn($mutator);
        $mutator
            ->method('orderBy')
            ->willReturn($mutator);
        $mutator
            ->method('limit')
            ->willReturn($mutator);
        $mutator
            ->method('withProviderRefId')
            ->with($externalId)
            ->willReturn($mutator);
        $this->transactionRepository
            ->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);
        $this->transactionRepository
            ->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn($transaction);

        $transaction->expects(self::never())
            ->method('setCancelled');

        $lock = $this->createMock(SharedLockInterface::class);
        $lock->expects(self::once())
            ->method('acquire')
            ->willReturn(true);

        $this->chargeRepository->expects(self::never())->method('buildMutator');
        $this->bus->expects(self::once())
            ->method('dispatch')
            ->with(self::isInstanceOf(AsyncCheckStatusMessage::class))
            ->willReturn(new Envelope(new \stdClass()));
        $this->lockFactory->expects(self::once())
            ->method('createLock')
            ->willReturn($lock);
        $this->checkStatusService->expects(self::never())->method('checkStatus');

        $service = $this->createService();
        $result = $service->process($provider, $dto, true);

        self::assertSame($charge, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testProcessWhenLockAcquiredAndSyncWillDoSyncCheckStatus(): void
    {
        $chargeId = 1;
        $provider = Provider::AMEX;
        $externalId = 'externalId';
        $dto = ProviderWebhookDto::create(
            $externalId,
            null,
            ObjectType::TRANSACTION,
        );

        $charge = $this->createMock(CheckoutCharge::class);
        $charge->method('getId')
            ->willReturn($chargeId);
        $transaction = $this->createMock(Transaction::class);
        $transaction->method('getCharge')
            ->willReturn($charge);

        $mutator = $this->createMock(TransactionDoctrineMutator::class);
        $mutator
            ->method('withProvider')
            ->willReturn($mutator);
        $mutator
            ->method('orderBy')
            ->willReturn($mutator);
        $mutator
            ->method('limit')
            ->willReturn($mutator);
        $mutator
            ->method('withProviderRefId')
            ->with($externalId)
            ->willReturn($mutator);
        $this->transactionRepository
            ->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);
        $this->transactionRepository
            ->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn($transaction);

        $transaction->expects(self::never())
            ->method('setCancelled');

        $lock = $this->createMock(SharedLockInterface::class);
        $lock->expects(self::once())
            ->method('acquire')
            ->willReturn(true);

        $this->chargeRepository->expects(self::never())->method('buildMutator');
        $this->bus->expects(self::never())
            ->method('dispatch');
        $this->lockFactory->expects(self::once())
            ->method('createLock')
            ->willReturn($lock);
        $this->checkStatusService->expects(self::once())
            ->method('checkStatus')
            ->with($charge, false);

        $service = $this->createService();
        $result = $service->process($provider, $dto, false);

        self::assertSame($charge, $result);
    }

    private function createService(): NotificationProcessor
    {
        return new NotificationProcessor(
            $this->chargeRepository,
            $this->transactionRepository,
            $this->checkStatusService,
            $this->bus,
            $this->lockFactory,
        );
    }
}
