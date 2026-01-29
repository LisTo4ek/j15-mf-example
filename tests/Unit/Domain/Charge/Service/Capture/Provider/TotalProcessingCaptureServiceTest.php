<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Capture\Provider;

use App\Domain\Charge\Service\Capture\Provider\TpCaptureService;
use App\Domain\Charge\Service\Provider\Tp\TpFlow;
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
use App\Provider\TotalProcessing\Dto\TpResultDto;
use App\Provider\TotalProcessing\Entity\TpPaymentCode;
use App\Provider\TotalProcessing\Entity\TpPaymentType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class TotalProcessingCaptureServiceTest extends TestCase
{
    private TpFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(TpFlow::class);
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
    #[DataProvider('supportedChargeDataProvider')]
    public function hasSupportWhenProviderIsTotalProcessingWillReturnTrue(callable $chargeGenerator): void
    {
        $charge = $chargeGenerator($this);

        $providerCharging = $this->createService();

        $result = $providerCharging->hasSupport($charge);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notTotalProcessingProviderDataProvider')]
    public function hasSupportWhenProviderNotTotalProcessingWillReturnFalse(
        ?Provider $provider,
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
    public function testCaptureWhenNotFoundSuccessfulAuthorizationWillReturnResultDtoWithStatusFailed(): void
    {
        $charge = $this->createCharge();

        $result = $this->createService()->capture($charge, $charge->getAmount());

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
            Provider::TOTAL_PROCESSING
        );
        $transaction->setStatus(TransactionStatus::SUCCESS);
        $transaction->setProviderRefId($transactionId);

        $charge->addTransaction($transaction);

        $tpResultDto = TpResultDto::create(
            TpPaymentCode::SUCCESS,
            TpPaymentType::CAPTURE,
            $transactionId,
            null,
            null,
            $charge->getAmount(),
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
                ) use ($tpResultDto): TpResultDto {
                    $transaction[] = new TransactionDto(
                        TransactionType::CAPTURE,
                        TransactionStatus::SUCCESS,
                        $charge->getAmount(),
                        $transactionId,
                        null,
                        new \DateTimeImmutable()
                    );

                    return $tpResultDto;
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
     * @return iterable<string, array{?Provider}>
     */
    public static function notTotalProcessingProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::TOTAL_PROCESSING === $provider) {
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
     * @return iterable<string, array{callable}>
     */
    public static function supportedChargeDataProvider(): iterable
    {
        yield 'with payment option CARD and charge type PAYMENT' => [
            static fn(TotalProcessingCaptureServiceTest $test) => $test->createCharge(),
        ];

        yield 'with payment option CARD_TOKEN and charge type PAYMENT' => [
            static fn(TotalProcessingCaptureServiceTest $test) => $test->createCharge(
                Provider::TOTAL_PROCESSING,
                PaymentOption::CARD_TOKEN
            ),
        ];
    }

    private function createService(): TpCaptureService
    {
        return new TpCaptureService(
            $this->flow
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        ?Provider $provider = Provider::TOTAL_PROCESSING,
        PaymentOption $paymentOption = PaymentOption::CARD,
    ): CheckoutCharge {
        return new CheckoutCharge(
            $this->createCheckoutPayment($paymentOption),
            1000.0,
            $provider
        );
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(PaymentOption $paymentOption): CheckoutPayment
    {
        return new CheckoutPayment(
            $this->createCheckout(),
            $paymentOption,
            1000.0,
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
            ->willReturn(Currency::USD);

        return $checkout;
    }
}
