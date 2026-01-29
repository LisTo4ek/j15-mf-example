<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Builder;

use App\Domain\Refund\Builder\RefundFactory;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class RefundFactoryTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testCreateWillCreateNewRefundEntity(): void
    {
        $checkout = self::createMock(Checkout::class);
        $charge = self::createMock(CheckoutCharge::class);
        $amount = 888.88;
        $provider = Provider::NET_BANX;

        $result = RefundFactory::create($checkout, $charge, $amount, $provider);

        self::assertInstanceOf(Refund::class, $result);
        self::assertEquals($checkout, $result->getCheckout());
        self::assertEquals($charge, $result->getCheckoutCharge());
        self::assertEqualsWithDelta($amount, $result->getAmount(), .001);
        self::assertEquals($provider, $result->getProvider());
    }
}
