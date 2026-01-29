<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Capture\Provider;

use App\Domain\Charge\Service\Capture\Provider\AmexCaptureService;
use App\Domain\Charge\Service\Provider\Amex\AmexFlow;
use App\Domain\Dto\CaptureResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use App\Provider\Amex\Dto\AmexResultDto;
use App\Provider\Amex\Enum\AmexAuthenticationStatus;
use App\Provider\Amex\Enum\AmexOrderStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class AmexCaptureServiceTest extends TestCase
{
    private AmexFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(AmexFlow::class);
    }

    protected function tearDown(): void
    {
        $this->flow = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testHasSupportWhenProviderIsAmexWillReturnTrue(): void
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
    public function testCaptureWhenChargeNotContainProviderTransactionIdWillReturnResultDtoWithStatusFailed(): void
    {
        $charge = $this->createCharge();

        $amount = $charge->getAmount() - 1.0;

        $capturingService = $this->createService();

        $result = $capturingService->capture($charge, $amount);

        self::assertInstanceOf(CaptureResultDto::class, $result);

        $transaction = $result->transactions[0] ?? null;

        self::assertInstanceOf(TransactionDto::class, $transaction);
        self::assertSame(TransactionType::CAPTURE, $transaction->type);
        self::assertSame(TransactionStatus::FAILED, $transaction->status);
        self::assertSame($amount, $transaction->amount);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCaptureWhenChargeNotContainSuccessfulAuthorizationWillReturnResultDtoWithStatusFailed(): void
    {
        $charge = $this->createCharge();
        $charge->setOrderReference('some_transaction_id');

        $capturingService = $this->createService();

        $result = $capturingService->capture($charge, $charge->getAmount());

        self::assertInstanceOf(CaptureResultDto::class, $result);

        $transaction = $result->transactions[0] ?? null;

        self::assertInstanceOf(TransactionDto::class, $transaction);
        self::assertSame(TransactionType::CAPTURE, $transaction->type);
        self::assertSame(TransactionStatus::FAILED, $transaction->status);
        self::assertSame($charge->getAmount(), $transaction->amount);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testCaptureWillReturnResultDtoWithStatusSuccess(): void
    {
        $charge = $this->createCharge();
        $charge->setOrderReference('some_transaction_id');

        $transactionId = 'some_transaction_id';
        $transaction = new Transaction(
            $charge,
            TransactionType::AUTHORIZATION,
            $charge->getAmount(),
            Provider::AMEX
        );
        $transaction->setStatus(TransactionStatus::SUCCESS);
        $transaction->setProviderRefId($transactionId);

        $charge->addTransaction($transaction);

        $amexResultDto = AmexResultDto::create(
            AmexOrderStatus::CAPTURED,
            AmexAuthenticationStatus::SUCCESSFUL
        );

        $this->flow->expects(self::once())
            ->method('capture')
            ->with($charge, $transactionId, $charge->getAmount(), self::isType('array'))
            ->willReturnCallback(
                static function (
                    CheckoutCharge $charge,
                    string $transactionId,
                    float $amount,
                    array &$transaction,
                ) use ($amexResultDto): AmexResultDto {
                    $transaction[] = new TransactionDto(
                        TransactionType::CAPTURE,
                        TransactionStatus::SUCCESS,
                        $charge->getAmount(),
                        $transactionId,
                        null,
                        new \DateTimeImmutable()
                    );

                    return $amexResultDto;
                }
            );

        $capturingService = $this->createService();

        $result = $capturingService->capture($charge, $charge->getAmount());

        self::assertInstanceOf(CaptureResultDto::class, $result);

        $transaction = $result->transactions[0] ?? null;

        self::assertInstanceOf(TransactionDto::class, $transaction);
        self::assertSame(TransactionType::CAPTURE, $transaction->type);
        self::assertSame(TransactionStatus::SUCCESS, $transaction->status);
        self::assertSame($charge->getAmount(), $transaction->amount);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('noAmexProviderDataProvider')]
    public function testHasSupportWhenProviderNotAmexWillReturnFalse(
        ?Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge($provider);

        $result = $providerCharging->hasSupport($charge);

        self::assertFalse($result);
    }

    /**
     * @return iterable<string, array{?Provider}>
     */
    public static function noAmexProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::AMEX === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }

        yield 'with provider is null' => [
            null,
        ];
    }

    /**
     * @throws Exception
     */
    private function createCharge(?Provider $provider = Provider::AMEX): CheckoutCharge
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
        return new CheckoutPayment(
            $this->createCheckout(),
            PaymentOption::CARD,
            2000.0,
            null,
            null,
            null,
            null
        );
    }

    /**
     * @throws Exception
     */
    private function createCheckout(): Checkout
    {
        $checkout = self::createMock(Checkout::class);

        $checkout->method('getCurrency')
            ->willReturn(Currency::EUR);

        return $checkout;
    }

    private function createService(): AmexCaptureService
    {
        return new AmexCaptureService(
            $this->flow
        );
    }
}
