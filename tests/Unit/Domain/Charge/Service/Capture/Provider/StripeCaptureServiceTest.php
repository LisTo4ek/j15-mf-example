<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Capture\Provider;

use App\Domain\Charge\Service\Capture\Provider\StripeCaptureService;
use App\Domain\Charge\Service\Provider\Stripe\StripeFlow;
use App\Domain\Dto\CaptureResultDto;
use App\Domain\Dto\TransactionDto;
use App\Domain\Helper\Money;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Entity\Transaction;
use App\Provider\Stripe\Dto\StripeCaptureResultDto;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeTransactionStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class StripeCaptureServiceTest extends TestCase
{
    private StripeFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(StripeFlow::class);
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
    public function hasSupportWhenProviderIsStripeWillReturnTrue(): void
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
    #[DataProvider('notStripeProviderDataProvider')]
    public function hasSupportWhenProviderNotStripeWillReturnFalse(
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
            Provider::STRIPE
        );
        $transaction->setStatus(TransactionStatus::SUCCESS);
        $transaction->setProviderRefId($transactionId);

        $charge->addTransaction($transaction);

        $stripeResultDto = StripeCaptureResultDto::create(
            transactionId: $transactionId,
            status: StripeTransactionStatus::SUCCEEDED,
            paymentIntentStatus: StripePaymentIntentStatus::SUCCEEDED,
            amount: Money::toInt($charge->getAmount()),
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
                ) use ($stripeResultDto): StripeCaptureResultDto {
                    $transaction[] = new TransactionDto(
                        TransactionType::CAPTURE,
                        TransactionStatus::SUCCESS,
                        $charge->getAmount(),
                        $transactionId,
                        null,
                        new \DateTimeImmutable()
                    );

                    return $stripeResultDto;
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
    public static function notStripeProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::STRIPE === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }

        yield 'with null provider' => [
            null,
        ];
    }

    private function createService(): StripeCaptureService
    {
        return new StripeCaptureService(
            $this->flow
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(?Provider $provider = Provider::STRIPE): CheckoutCharge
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
