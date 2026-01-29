<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy\DiscountPaymentOptionStrategy;
use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class DiscountPaymentOptionStrategyTest extends TestCase
{
    #[Test]
    public function testGetPaymentOptionWillReturnPaymentOptionDiscount(): void
    {
        $strategy = $this->createStrategy();

        self::assertSame(PaymentOption::DISCOUNT, $strategy->getPaymentOption());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testAvailableWillReturnTrue(): void
    {
        $strategy = $this->createStrategy();

        $available = $strategy->available($this->createMock(Checkout::class));

        self::assertTrue($available);
    }

    private function createStrategy(): DiscountPaymentOptionStrategy
    {
        return new DiscountPaymentOptionStrategy();
    }
}
