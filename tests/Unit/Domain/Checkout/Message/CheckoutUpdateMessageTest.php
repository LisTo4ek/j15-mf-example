<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Message;

use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Entity\Checkout;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutUpdateMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testCreateWillCreateNewChargeChargingMessage(): void
    {
        $checkout = self::createMock(Checkout::class);

        $message = CheckoutUpdateMessage::create($checkout);

        self::assertInstanceOf(CheckoutUpdateMessage::class, $message);
        self::assertEquals($checkout, $message->checkout);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testGetObjectWillReturnCheckoutObject(): void
    {
        $checkout = self::createMock(Checkout::class);

        $message = CheckoutUpdateMessage::create($checkout);

        self::assertInstanceOf(Checkout::class, $message->getLockObject());
        self::assertEquals($checkout, $message->getLockObject());
    }
}
