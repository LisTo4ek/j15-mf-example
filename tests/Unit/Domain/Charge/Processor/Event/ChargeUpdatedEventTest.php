<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Processor\Event;

use App\Domain\Charge\Processor\Event\ChargeUpdatedEvent;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ChargeUpdatedEventTest extends TestCase
{
    /**
     * @throws Exception
     */
    public function testCreateWillCreateNewChargeUpdatedEvent(): void
    {
        $uuid = Uuid::v4();

        $checkout = self::createMock(Checkout::class);
        $checkout->method('getId')->willReturn($uuid);

        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getId')->willReturn(1);
        $charge->method('getCheckout')->willReturn($checkout);

        $event = ChargeUpdatedEvent::create($charge);

        self::assertInstanceOf(ChargeUpdatedEvent::class, $event);
        self::assertEquals($charge->getId(), $event->id);
        self::assertEquals($charge->getCheckout()->getId()->toRfc4122(), $event->checkoutId);
    }
}
