<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsService;
use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsServiceInterface;
use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutPaymentOptionsServiceTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testDetermineWhenStrategyReturnTrueReturnPaymentOption(): void
    {
        $checkout = self::createMock(Checkout::class);

        $paymentOption = PaymentOption::CARD;
        $strategy = self::createMock(CheckoutPaymentOptionsServiceInterface::class);
        $strategy->expects(self::once())
            ->method('getPaymentOption')
            ->willReturn($paymentOption);
        $strategy->expects(self::once())
            ->method('available')
            ->with($checkout)
            ->willReturn(true);

        $strategies = [$strategy];

        $service = $this->createService($strategies);

        $paymentOptions = $service->determine($checkout);

        self::assertSame([$paymentOption], $paymentOptions);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testDetermineWhenStrategyReturnFalseNotReturnPaymentOption(): void
    {
        $checkout = self::createMock(Checkout::class);

        $paymentOption1 = PaymentOption::VOUCHER;
        $strategy1 = self::createMock(CheckoutPaymentOptionsServiceInterface::class);
        $strategy1->expects(self::once())
            ->method('getPaymentOption')
            ->willReturn($paymentOption1);
        $strategy1->expects(self::once())
            ->method('available')
            ->with($checkout)
            ->willReturn(true);

        $paymentOption2 = PaymentOption::POINTS;
        $strategy2 = self::createMock(CheckoutPaymentOptionsServiceInterface::class);
        $strategy2->expects(self::never())
            ->method('getPaymentOption')
            ->willReturn($paymentOption2);
        $strategy2->expects(self::once())
            ->method('available')
            ->with($checkout)
            ->willReturn(false);

        $strategies = [$strategy1, $strategy2];

        $service = $this->createService($strategies);

        $paymentOptions = $service->determine($checkout);

        self::assertSame([$paymentOption1], $paymentOptions);
    }

    /**
     * @param iterable<CheckoutPaymentOptionsServiceInterface> $strategies
     */
    private function createService(iterable $strategies): CheckoutPaymentOptionsService
    {
        return new CheckoutPaymentOptionsService(
            $strategies,
        );
    }
}
