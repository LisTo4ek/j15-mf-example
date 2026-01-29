<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\Provider\NetBanxCheckStatusService;
use App\Domain\Dto\CheckResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Currency;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use App\Provider\NetBanx\Command\FetchPaymentCommand;
use App\Provider\NetBanx\Dto\NetBanxResultDto;
use App\Provider\NetBanx\NetBanxService;
use App\Provider\NetBanx\Response\NetBanxStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class NetBanxCheckStatusServiceTest extends TestCase
{
    private NetBanxService|MockObject|null $providerService = null;

    /**
     * @throws Exception
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->providerService = self::createMock(NetBanxService::class);
    }

    public function tearDown(): void
    {
        $this->providerService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testHasSupportWhenProviderIsNetBanxWillReturnTrue(): void
    {
        $providerCharging = $this->createService();
        $charge = $this->createCharge();

        $result = $providerCharging->hasSupport($charge);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notNetBanxProviderDataProvider')]
    public function testHasSupportWhenProviderNotNetBanxWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge($provider);

        $result = $providerCharging->hasSupport($charge);

        self::assertFalse($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckWhenChargeNotHasTransactionWithProviderRefIdWillReturnNull(): void
    {
        $charge = $this->createCharge();

        $this->providerService->expects(self::never())
            ->method('retrieve');

        $checker = $this->createService();

        $result = $checker->checkStatus($charge);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCheckWhenProviderReturnResultDtoWillReturnResult(): void
    {
        $providerRefId = 'test_ref_id';

        $charge = $this->createCharge();

        $transaction = new Transaction($charge, TransactionType::CAPTURE, $charge->getAmount(), Provider::NET_BANX);
        $transaction->setProviderRefId($providerRefId);

        $charge->addTransaction($transaction);

        $declineReason = 'test_decline_reason';

        $resultDto = NetBanxResultDto::create(
            NetBanxStatus::DECLINED,
            $providerRefId,
            $declineReason,
            $charge->getAmount()
        );

        $this->providerService->expects(self::atLeastOnce())
            ->method('retrieve')
            ->with(self::isInstanceOf(FetchPaymentCommand::class))
            ->willReturn($resultDto);

        $checker = $this->createService();

        $result = $checker->checkStatus($charge);

        self::assertInstanceOf(CheckResultDto::class, $result);
        self::assertCount(1, $result->transactions);
        self::assertInstanceOf(TransactionDto::class, $result->transactions[0]);
        self::assertEquals(TransactionType::CAPTURE, $result->transactions[0]->type);
        self::assertEquals(TransactionStatus::FAILED, $result->transactions[0]->status);
        self::assertEquals($providerRefId, $result->transactions[0]->providerRefId);
        self::assertEquals($declineReason, $result->transactions[0]->declineReason);
        self::assertSame($charge->getAmount(), $result->transactions[0]->amount);
    }

    /**
     * @return iterable<string, array{Provider}>
     */
    public static function notNetBanxProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::NET_BANX === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    /**
     * @throws Exception
     */
    private function createCharge(Provider $provider = Provider::NET_BANX): CheckoutCharge
    {
        return new CheckoutCharge(
            $this->createCheckoutPayment(),
            1000.0,
            $provider
        );
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(): CheckoutPayment
    {
        $checkoutPayment = self::createMock(CheckoutPayment::class);

        $checkoutPayment->method('getCurrency')
            ->willReturn(Currency::USD);

        return $checkoutPayment;
    }

    private function createService(): NetBanxCheckStatusService
    {
        return new NetBanxCheckStatusService(
            $this->providerService
        );
    }
}
