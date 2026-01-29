<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy\CardTokenPaymentOptionStrategy;
use App\Entity\Checkout;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CardTokenPaymentOptionStrategyTest extends TestCase
{
    #[Test]
    public function testGetPaymentOptionWillReturnPaymentOptionCardToken(): void
    {
        $strategy = $this->createStrategy();

        self::assertSame(PaymentOption::CARD_TOKEN, $strategy->getPaymentOption());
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
    private function createCheckout(Currency $currency): Checkout
    {
        $checkout = $this->createMock(Checkout::class);
        $checkout->expects(self::once())
            ->method('getCurrency')
            ->willReturn($currency);

        return $checkout;
    }

    private function createStrategy(): CardTokenPaymentOptionStrategy
    {
        return new CardTokenPaymentOptionStrategy();
    }

    /**
     * @return iterable<string, array{callable}>
     */
    public static function notSuitableCheckoutDataProvider(): iterable
    {
        foreach (Currency::cases() as $currency) {
            if (\in_array($currency, [Currency::GBP, Currency::EUR, Currency::USD], true)) {
                continue;
            }

            yield "with currency $currency->value" => [
                static fn (CardTokenPaymentOptionStrategyTest $test): Checkout => $test->createCheckout($currency),
            ];
        }
    }

    /**
     * @return iterable<string, array{callable}>
     */
    public static function suitableCheckoutDataProvider(): iterable
    {
        foreach (Currency::cases() as $currency) {
            if (!\in_array($currency, [Currency::GBP, Currency::EUR, Currency::USD], true)) {
                continue;
            }

            yield "with currency $currency->value" => [
                static fn (CardTokenPaymentOptionStrategyTest $test): Checkout => $test->createCheckout($currency),
            ];
        }
    }
}
