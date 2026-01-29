<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy\AffirmPaymentOptionStrategy;
use App\Entity\Checkout;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class AffirmPaymentOptionStrategyTest extends TestCase
{
    #[Test]
    public function testGetPaymentOptionWillReturnPaymentOptionAffirm(): void
    {
        $strategy = $this->createStrategy();

        self::assertSame(PaymentOption::AFFIRM, $strategy->getPaymentOption());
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

    private function createStrategy(): AffirmPaymentOptionStrategy
    {
        return new AffirmPaymentOptionStrategy();
    }

    /**
     * @return iterable<string, array<callable>>
     */
    public static function notSuitableCheckoutDataProvider(): iterable
    {
        foreach (Currency::cases() as $currency) {
            yield "with currency $currency->value" => [
                static function (AffirmPaymentOptionStrategyTest $test) use ($currency): Checkout {
                    return $test->createCheckout($currency);
                },
            ];
        }

        yield 'with amount less 500' => [
            static fn (AffirmPaymentOptionStrategyTest $test): Checkout => $test->createCheckout(Currency::USD, 499.99),
        ];
    }

    /**
     * @return iterable<string, array<callable>>
     */
    public static function suitableCheckoutDataProvider(): iterable
    {
        yield 'with currency USD and amount more or equals 500' => [
            static fn (AffirmPaymentOptionStrategyTest $test): Checkout => $test->createCheckout(Currency::USD, 500.0),
        ];
    }

    /**
     * @throws Exception
     */
    private function createCheckout(Currency $currency, ?float $amount = null): Checkout
    {
        $checkout = $this->createMock(Checkout::class);
        $checkout->expects(self::once())
            ->method('getCurrency')
            ->willReturn($currency);

        if (null !== $amount) {
            $checkout->expects(self::once())
                ->method('getAmount')
                ->willReturn($amount);
        }

        return $checkout;
    }
}
