<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Message;

use App\Domain\Checkout\Message\CheckoutChargeMessage;
use App\Entity\Checkout;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutChargeMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('autoValueDataProvider')]
    public function testCreateWillCreateNewChargeChargingMessage(
        bool $auto
    ): void {
        $checkout = self::createMock(Checkout::class);
        $returnUrl = 'some_url';

        $message = CheckoutChargeMessage::create($checkout, $auto, $returnUrl);

        self::assertInstanceOf(CheckoutChargeMessage::class, $message);
        self::assertEquals($checkout, $message->checkout);
        self::assertEquals($auto, $message->auto);
        self::assertEquals($returnUrl, $message->returnUrl);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testGetObjectWillReturnCheckoutObject(): void
    {
        $checkout = self::createMock(Checkout::class);

        $message = CheckoutChargeMessage::create($checkout, true, null);

        self::assertInstanceOf(Checkout::class, $message->getLockObject());
        self::assertEquals($checkout, $message->getLockObject());
    }

    /**
     * @return iterable<string, array<bool>>
     */
    public static function autoValueDataProvider(): iterable
    {
        yield 'with auto is true' => [
            true,
        ];

        yield 'with auto is false' => [
            false,
        ];
    }
}
