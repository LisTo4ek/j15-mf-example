<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Message;

use App\Domain\Checkout\Message\CheckoutCancelMessage;
use App\Entity\Checkout;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutCancelMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function createWillCreateNewChargeChargingMessage(): void
    {
        $checkout = self::createMock(Checkout::class);

        $message = CheckoutCancelMessage::create($checkout);

        self::assertInstanceOf(CheckoutCancelMessage::class, $message);
        self::assertEquals($checkout, $message->checkout);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function getObjectWillReturnCheckoutObject(): void
    {
        $checkout = self::createMock(Checkout::class);

        $message = CheckoutCancelMessage::create($checkout);

        self::assertInstanceOf(Checkout::class, $message->getLockObject());
        self::assertEquals($checkout, $message->getLockObject());
    }
}
