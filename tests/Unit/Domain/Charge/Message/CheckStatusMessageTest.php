<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Message;

use App\Domain\Charge\Message\CheckStatusMessage;
use App\Entity\CheckoutCharge;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckStatusMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function createWillCreateNewChargeChargingMessageWithDefaultForce(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $message = CheckStatusMessage::create($charge);

        self::assertInstanceOf(CheckStatusMessage::class, $message);
        self::assertEquals($charge, $message->charge);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function createWhenPassForceWillCreateNewChargeChargingMessageWithPassForce(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $message = CheckStatusMessage::create($charge);

        self::assertInstanceOf(CheckStatusMessage::class, $message);
        self::assertEquals($charge, $message->charge);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function getObjectWillReturnCheckoutChargeObject(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $message = CheckStatusMessage::create($charge);

        self::assertInstanceOf(CheckoutCharge::class, $message->getLockObject());
        self::assertEquals($charge, $message->getLockObject());
    }
}
