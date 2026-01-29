<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service;

use App\Domain\Checkout\Interfaces\CheckoutChargesHolderInterface;
use App\Domain\Checkout\Interfaces\CheckoutPaymentsHolderInterface;
use App\Domain\Checkout\Service\CheckoutAmountCalculator;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use Doctrine\Common\Collections\ArrayCollection;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutAmountCalculatorTest extends TestCase
{
    private ?CheckoutAmountCalculator $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new CheckoutAmountCalculator();
    }

    protected function tearDown(): void
    {
        $this->service = null;

        parent::tearDown();
    }

    /**
     * @param array<CheckoutCharge> $charges
     *
     * @throws Exception
     */
    #[Test]
    #[DataProvider('getData')]
    public function testGetCapturedAmount(
        array $charges,
        float $expectedAmount,
    ): void {
        $checkout = self::createMock(CheckoutChargesHolderInterface::class);
        $checkout->method('getCharges')
            ->willReturn(new ArrayCollection($charges));

        $amount = $this->service->getCapturedAmount($checkout);

        self::assertEquals($expectedAmount, $amount);
    }

    /**
     * @return iterable<int, array{0: array<CheckoutCharge>, 1: float}>
     */
    public static function getData(): iterable
    {
        /** @var CheckoutCharge|MockInterface $ch1 */
        $ch1 = \Mockery::spy(CheckoutCharge::class);
        $ch1->shouldReceive('getType')->andReturn(CheckoutChargeType::PAYMENT);
        $ch1->shouldReceive('getCapturedAmount')->andReturn(null);

        /** @var CheckoutCharge|MockInterface $ch2 */
        $ch2 = \Mockery::spy(CheckoutCharge::class);
        $ch2->shouldReceive('getType')->andReturn(CheckoutChargeType::PAYMENT);
        $ch2->shouldReceive('getCapturedAmount')->andReturn(100.0);

        /** @var CheckoutCharge|MockInterface $ch3 */
        $ch3 = \Mockery::spy(CheckoutCharge::class);
        $ch3->shouldReceive('getType')->andReturn(CheckoutChargeType::PAYMENT);
        $ch3->shouldReceive('getCapturedAmount')->andReturn(50.50);

        /** @var CheckoutCharge|MockInterface $ch4 */
        $ch4 = \Mockery::spy(CheckoutCharge::class);
        $ch4->shouldReceive('getType')->andReturn(CheckoutChargeType::PAYMENT);
        $ch4->shouldReceive('getCapturedAmount')->andReturn(1.0);

        /** @var CheckoutCharge|MockInterface $ch5 */
        $ch5 = \Mockery::spy(CheckoutCharge::class);
        $ch5->shouldReceive('getType')->andReturn(CheckoutChargeType::VERIFICATION);
        $ch5->shouldReceive('getCapturedAmount')->andReturn(3.0);

        /** @var CheckoutCharge|MockInterface $ch6 */
        $ch6 = \Mockery::spy(CheckoutCharge::class);
        $ch6->shouldReceive('getType')->andReturn(CheckoutChargeType::CARD_VALIDATION);
        $ch6->shouldReceive('getCapturedAmount')->andReturn(5.0);

        yield [
            [],
            0.0,
        ];

        yield [
            [$ch1],
            0.0,
        ];

        yield [
            [$ch2],
            100.0,
        ];

        yield [
            [$ch3],
            50.50,
        ];

        yield [
            [$ch4],
            1.0,
        ];

        yield [
            [$ch5],
            0.0,
        ];

        yield [
            [$ch6],
            0.0,
        ];

        yield [
            [$ch1, $ch2, $ch6],
            100.0,
        ];

        yield [
            [$ch1, $ch2, $ch6, $ch4],
            101.0,
        ];

        yield [
            [$ch1, $ch2, $ch3, $ch5, $ch4],
            151.50,
        ];
    }

    /**
     * @param array<CheckoutPayment> $payments
     *
     * @throws Exception
     */
    #[Test]
    #[DataProvider('getPaymentsDiscountData')]
    public function testGetTotalPaymentsDiscountAmount(
        array $payments,
        float $expectedAmount,
    ): void {
        $checkout = self::createMock(CheckoutPaymentsHolderInterface::class);
        $checkout->method('getPayments')
            ->willReturn(new ArrayCollection($payments));

        $amount = $this->service->getTotalPaymentsDiscountAmount($checkout);

        self::assertEquals($expectedAmount, $amount);
    }

    /**
     * @param array<CheckoutPayment> $payments
     *
     * @throws Exception
     */
    #[Test]
    #[DataProvider('getPaymentsDiscountData')]
    public function testGetTotalPaymentsChargingAmount(
        array $payments,
        float $expectedAmount,
    ): void {
        $total = 100.0;

        $checkout = self::createMock(Checkout::class);
        $checkout->method('getPayments')
            ->willReturn(new ArrayCollection($payments));
        $checkout->method('getAmount')
            ->willReturn($total);

        $amount = $this->service->getTotalPaymentsChargingAmount($checkout);

        self::assertEquals($total - $expectedAmount, $amount);
    }

    /**
     * @return iterable<int, array{0: array<CheckoutPayment>, 1: float}>
     */
    public static function getPaymentsDiscountData(): iterable
    {
        $amounts = [
            PaymentOption::AFFIRM->value => 1.0,
            PaymentOption::CARD->value => 2.0,
            PaymentOption::CARD_TOKEN->value => 3.0,
            PaymentOption::CARD_TERMINAL->value => 4.0,
            PaymentOption::CARD_TOKEN_TERMINAL->value => 5.0,
            PaymentOption::POINTS->value => 6.0,
            PaymentOption::WIRE_TRANSFER->value => 7.0,
            PaymentOption::VOUCHER->value => 8.0,
            PaymentOption::DISCOUNT->value => 9.0,
            PaymentOption::PROMO_CODE->value => 10.0,
            PaymentOption::PAY_BY_BANK->value => 11.0,
        ];

        $discountTypes = [
            PaymentOption::POINTS,
            PaymentOption::VOUCHER,
            PaymentOption::DISCOUNT,
            PaymentOption::PROMO_CODE,
        ];

        foreach (PaymentOption::cases() as $paymentOption) {
            if (\in_array($paymentOption, $discountTypes, true)) {
                $expectedAmount = $amounts[$paymentOption->value];
            } else {
                $expectedAmount = 0.0;
            }

            /** @var CheckoutPayment|MockInterface $p */
            $p = \Mockery::spy(CheckoutPayment::class);
            $p->shouldReceive('getPaymentOption')
                ->andReturn($paymentOption);
            $p->shouldReceive('getAmount')
                ->andReturn($amounts[$paymentOption->value]);

            yield [
                [$p],
                $expectedAmount,
            ];
        }

        /** @var CheckoutPayment|MockInterface $p1 */
        $p1 = \Mockery::spy(CheckoutPayment::class);
        $p1->shouldReceive('getPaymentOption')
            ->andReturn(PaymentOption::POINTS);
        $p1->shouldReceive('getAmount')
            ->andReturn(5.25);

        /** @var CheckoutPayment|MockInterface $p2 */
        $p2 = \Mockery::spy(CheckoutPayment::class);
        $p2->shouldReceive('getPaymentOption')
            ->andReturn(PaymentOption::POINTS);
        $p2->shouldReceive('getAmount')
            ->andReturn(2.75);

        /** @var CheckoutPayment|MockInterface $p3 */
        $p3 = \Mockery::spy(CheckoutPayment::class);
        $p3->shouldReceive('getPaymentOption')
            ->andReturn(PaymentOption::CARD);
        $p3->shouldReceive('getAmount')
            ->andReturn(100.0);

        yield [
            [$p1, $p2, $p3],
            8.0,
        ];
    }
}
