<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Processor\Event;

use App\Domain\Refund\Processor\Event\RefundCreatedEvent;
use App\Entity\Refund;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RefundCreatedEventTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testCreateWillCreateRefundCreatedEvent(): void
    {
        $uuid = Uuid::v4();
        $refund = self::createMock(Refund::class);
        $refund->method('getId')->willReturn($uuid);

        $result = RefundCreatedEvent::create($refund);

        self::assertInstanceOf(RefundCreatedEvent::class, $result);
        self::assertEquals($uuid->toRfc4122(), $result->id);
    }
}
