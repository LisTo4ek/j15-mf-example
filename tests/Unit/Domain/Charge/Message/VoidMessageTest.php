<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Message;

use App\Domain\Charge\Message\VoidMessage;
use App\Entity\CheckoutCharge;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class VoidMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function createWillCreateNewChargeVoidingMessage(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $message = VoidMessage::create($charge);

        self::assertInstanceOf(VoidMessage::class, $message);
        self::assertEquals($charge, $message->charge);
    }
}
