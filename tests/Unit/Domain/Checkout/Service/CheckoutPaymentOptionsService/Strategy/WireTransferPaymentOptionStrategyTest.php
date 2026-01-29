<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy\WireTransferPaymentOptionStrategy;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class WireTransferPaymentOptionStrategyTest extends TestCase
{
    #[Test]
    public function testGetPaymentOptionWillReturnPaymentOptionWireTransfer(): void
    {
        $strategy = $this->createStrategy();

        self::assertSame(PaymentOption::WIRE_TRANSFER, $strategy->getPaymentOption());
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
    private function createCheckout(?CheckoutFlowType $flowType): Checkout
    {
        $checkout = $this->createMock(Checkout::class);
        $checkout->expects(self::once())
            ->method('getFlowType')
            ->willReturn($flowType);

        return $checkout;
    }

    private function createStrategy(): WireTransferPaymentOptionStrategy
    {
        return new WireTransferPaymentOptionStrategy();
    }

    /**
     * @return iterable<string, array{callable}>
     */
    public static function notSuitableCheckoutDataProvider(): iterable
    {
        foreach (CheckoutFlowType::cases() as $flowType) {
            if (CheckoutFlowType::BET !== $flowType) {
                continue;
            }

            yield "with flowType $flowType->value" => [
                static fn (WireTransferPaymentOptionStrategyTest $test): Checkout => $test->createCheckout($flowType),
            ];
        }
    }

    /**
     * @return iterable<string, array{callable}>
     */
    public static function suitableCheckoutDataProvider(): iterable
    {
        foreach (CheckoutFlowType::cases() as $flowType) {
            if (CheckoutFlowType::BET === $flowType) {
                continue;
            }

            yield "with flowType $flowType->value" => [
                static fn (WireTransferPaymentOptionStrategyTest $test): Checkout => $test->createCheckout($flowType),
            ];
        }

        yield 'with null flowType' => [
            static fn (WireTransferPaymentOptionStrategyTest $test): Checkout => $test->createCheckout(null),
        ];
    }
}
