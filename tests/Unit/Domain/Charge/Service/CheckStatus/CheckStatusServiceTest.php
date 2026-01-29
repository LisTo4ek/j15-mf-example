<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\CheckStatus;

use App\Domain\Charge\Service\ChargeProcessService;
use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Charge\Service\CheckStatus\CheckStatusService;
use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Dto\CheckResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Collection\TransactionCollection;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckStatusServiceTest extends TestCase
{
    /** @var array<CheckStatusServiceInterface>|null */
    private ?array $services = null;
    private ChargeUpdateService|MockObject|null $chargeUpdateService = null;
    private ChargeProcessService|MockObject|null $chargeProcessService = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->services = [];
        $this->chargeUpdateService = self::createMock(ChargeUpdateService::class);
        $this->chargeProcessService = self::createMock(ChargeProcessService::class);
    }

    public function tearDown(): void
    {
        $this->services = null;
        $this->chargeUpdateService = null;
        $this->chargeProcessService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckStatusWhenForceIsFalseAndChargeNotHasStatusPendingWillReturnFalse(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $charge->expects(self::once())
            ->method('getStatus')
            ->willReturn(CheckoutChargeStatus::OK);

        $service = $this->createService();

        $result = $service->checkStatus($charge, false);

        self::assertFalse($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckStatusWhenChargeNotHasProviderWillReturnTrue(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $charge->expects(self::once())
            ->method('getStatus')
            ->willReturn(CheckoutChargeStatus::PENDING);

        $charge->method('getProvider')
            ->willReturn(null);

        $transaction = self::createMock(Transaction::class);

        $charge->method('getTransactions')
            ->willReturn(new TransactionCollection([$transaction]));

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge, self::isInstanceOf(CheckResultDto::class));

        $service = $this->createService();

        $result = $service->checkStatus($charge, false);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckStatusWhenChargeNotHasProviderRefIdWillReturnTrue(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $charge->expects(self::once())
            ->method('getStatus')
            ->willReturn(CheckoutChargeStatus::PENDING);

        $provider = Provider::STRIPE;

        $charge->method('getProvider')
            ->willReturn($provider);

        $charge->method('getOrderReference')
            ->willReturn(null);

        $transaction = self::createMock(Transaction::class);

        $charge->method('getTransactions')
            ->willReturn(new TransactionCollection([$transaction]));

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge, self::isInstanceOf(CheckResultDto::class));

        $service = $this->createService();

        $result = $service->checkStatus($charge, false);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckStatusWhenProviderServiceForChargeNotFoundWillReturnFalse(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $charge->expects(self::once())
            ->method('getStatus')
            ->willReturn(CheckoutChargeStatus::PENDING);

        $provider = Provider::STRIPE;

        $charge->method('getProvider')
            ->willReturn($provider);

        $providerTransactionId = 'providerTransactionId';
        $charge->method('getOrderReference')
            ->willReturn($providerTransactionId);

        $this->chargeUpdateService->expects(self::never())
            ->method('updateCharge');

        $service = $this->createService();

        $result = $service->checkStatus($charge, false);

        self::assertFalse($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckStatusWhenProviderServiceNotReturnResultWillReturnTrue(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $charge->expects(self::once())
            ->method('getStatus')
            ->willReturn(CheckoutChargeStatus::PENDING);

        $provider = Provider::STRIPE;

        $charge->method('getProvider')
            ->willReturn($provider);

        $providerTransactionId = 'providerTransactionId';
        $charge->method('getOrderReference')
            ->willReturn($providerTransactionId);

        $service = self::createMock(CheckStatusServiceInterface::class);
        $service->method('hasSupport')
            ->willReturn(true);

        $service->method('checkStatus')
            ->with($charge)
            ->willReturn(null);

        $this->services = [$service];

        $this->chargeUpdateService->expects(self::once())
            ->method('pendingCharge')
            ->with($charge);

        $this->chargeUpdateService->expects(self::never())
            ->method('updateCharge');

        $service = $this->createService();

        $result = $service->checkStatus($charge, false);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckStatusWillProcessedChargeAndReturnTrue(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $charge->expects(self::once())
            ->method('getStatus')
            ->willReturn(CheckoutChargeStatus::PENDING);

        $providerTransactionId = 'providerTransactionId';
        $provider = Provider::STRIPE;
        $amount = 10.0;
        $transactionType = TransactionType::CAPTURE;

        $chargeTransaction = new Transaction(
            $charge,
            $transactionType,
            $amount,
            $provider
        );
        $chargeTransaction->setProviderRefId($providerTransactionId);

        $charge->method('getTransactions')
            ->willReturn(new TransactionCollection([$chargeTransaction]));

        $charge->method('getProvider')
            ->willReturn($provider);

        $charge->method('getOrderReference')
            ->willReturn($providerTransactionId);

        $service = self::createMock(CheckStatusServiceInterface::class);
        $service->method('hasSupport')
            ->willReturn(true);

        $transaction = new TransactionDto(
            TransactionType::CAPTURE,
            TransactionStatus::SUCCESS,
            $amount,
            $providerTransactionId
        );

        $checkResultDto = CheckResultDto::create([$transaction]);

        $service->method('checkStatus')
            ->with($charge)
            ->willReturn($checkResultDto);

        $this->services = [$service];

        $this->chargeUpdateService->expects(self::never())
            ->method('pendingCharge');

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge')
            ->with($charge, $checkResultDto);

        $service = $this->createService();

        $result = $service->checkStatus($charge, false);

        self::assertTrue($result);
    }

    private function createService(): CheckStatusService
    {
        return new CheckStatusService(
            $this->services,
            $this->chargeUpdateService,
            $this->chargeProcessService
        );
    }
}
