<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy\PromoCodePaymentOptionStrategy;
use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class PromoCodePaymentOptionStrategyTest extends TestCase
{
    #[Test]
    public function testGetPaymentOptionWillReturnPaymentOptionPromoCode(): void
    {
        $strategy = $this->createStrategy();

        self::assertSame(PaymentOption::PROMO_CODE, $strategy->getPaymentOption());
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

    private function createStrategy(): PromoCodePaymentOptionStrategy
    {
        return new PromoCodePaymentOptionStrategy();
    }
}
