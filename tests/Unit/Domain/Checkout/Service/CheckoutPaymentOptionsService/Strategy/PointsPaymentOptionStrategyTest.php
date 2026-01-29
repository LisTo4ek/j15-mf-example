<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy\PointsPaymentOptionStrategy;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class PointsPaymentOptionStrategyTest extends TestCase
{
    #[Test]
    public function testGetPaymentOptionWillReturnPaymentOptionPoints(): void
    {
        $strategy = $this->createStrategy();

        self::assertSame(PaymentOption::POINTS, $strategy->getPaymentOption());
    }

    #[Test]
    #[DataProvider('notSuitableCheckoutDataProvider')]
    public function testAvailableWillReturnFalse(
        callable $checkoutGenerator,
    ): void {
        $checkout = $checkoutGenerator($this);

        $strategy = $this->createStrategy();

        $available = $strategy->available($checkout);

        self::assertFalse($available);
    }

    #[Test]
    #[DataProvider('suitableCheckoutDataProvider')]
    public function testAvailableWillReturnTrue(
        callable $checkoutGenerator,
    ): void {
        $checkout = $checkoutGenerator($this);

        $strategy = $this->createStrategy();

        $available = $strategy->available($checkout);

        self::assertTrue($available);
    }

    /**
     * @throws Exception
     */
    private function createCheckout(
        Currency $currency,
        CheckoutFlowType $flowType,
    ): Checkout {
        $checkout = $this->createMock(Checkout::class);

        $checkout
            ->method('getCurrency')
            ->willReturn($currency);

        $checkout
            ->method('getFlowType')
            ->willReturn($flowType);

        return $checkout;
    }

    private function createStrategy(): PointsPaymentOptionStrategy
    {
        return new PointsPaymentOptionStrategy();
    }

    /**
     * @return iterable<string, array{callable}>
     */
    public static function notSuitableCheckoutDataProvider(): iterable
    {
        foreach (Currency::cases() as $currency) {
            if (Currency::USD === $currency) {
                continue;
            }

            foreach (CheckoutFlowType::cases() as $flowType) {
                if (CheckoutFlowType::BET === $flowType) {
                    continue;
                }

                yield "with currency $currency->value and flow type $flowType->value" => [
                    static fn (PointsPaymentOptionStrategyTest $test): Checkout => $test->createCheckout(
                        $currency,
                        $flowType
                    ),
                ];
            }
        }
    }

    /**
     * @return iterable<string, array{callable}>
     */
    public static function suitableCheckoutDataProvider(): iterable
    {
        foreach (Currency::cases() as $currency) {
            if (Currency::USD !== $currency) {
                continue;
            }

            foreach (CheckoutFlowType::cases() as $flowType) {
                if (CheckoutFlowType::BET === $flowType) {
                    continue;
                }

                yield "with currency $currency->value and flow type $flowType->value" => [
                    static fn (PointsPaymentOptionStrategyTest $test): Checkout => $test->createCheckout(
                        $currency,
                        $flowType
                    ),
                ];
            }
        }
    }
}
