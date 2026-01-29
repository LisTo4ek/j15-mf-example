<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Processor\Event;

use App\Domain\Checkout\Processor\Event\CheckoutCreatedEvent;
use App\Entity\Checkout;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CheckoutCreatedEventTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testCreateWillCreateNewChargeChargingMessage(): void
    {
        $uuid = Uuid::v4();

        $checkout = self::createMock(Checkout::class);
        $checkout->method('getId')->willReturn($uuid);

        $event = CheckoutCreatedEvent::create($checkout);

        self::assertInstanceOf(CheckoutCreatedEvent::class, $event);
        self::assertEquals($uuid->toRfc4122(), $event->id);
    }
}
