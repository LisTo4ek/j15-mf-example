<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Message;

use App\Domain\Refund\Message\RefundCreateMessage;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class RefundCreateMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testCreateWillCreateRefundCreateMessage(): void
    {
        $checkout = self::createMock(Checkout::class);
        $charge = self::createMock(CheckoutCharge::class);
        $amount = 777.58;
        $provider = Provider::STRIPE;

        $result = RefundCreateMessage::create($checkout, $charge, $amount, $provider);

        self::assertInstanceOf(RefundCreateMessage::class, $result);
        self::assertEquals($checkout, $result->checkout);
        self::assertEquals($charge, $result->charge);
        self::assertEqualsWithDelta($amount, $result->amount, .001);
        self::assertEquals($provider, $result->provider);
    }
}
