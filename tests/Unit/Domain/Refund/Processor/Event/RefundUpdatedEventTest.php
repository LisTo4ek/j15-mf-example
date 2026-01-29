<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Processor\Event;

use App\Domain\Refund\Processor\Event\RefundUpdatedEvent;
use App\Entity\Refund;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RefundUpdatedEventTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testCreateWillCreateRefundUpdatedEvent(): void
    {
        $uuid = Uuid::v4();
        $refund = self::createMock(Refund::class);
        $refund->method('getId')->willReturn($uuid);

        $result = RefundUpdatedEvent::create($refund);

        self::assertInstanceOf(RefundUpdatedEvent::class, $result);
        self::assertEquals($uuid->toRfc4122(), $result->id);
    }
}
