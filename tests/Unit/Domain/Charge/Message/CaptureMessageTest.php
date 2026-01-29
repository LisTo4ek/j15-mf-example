<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Message;

use App\Domain\Charge\Message\CaptureMessage;
use App\Entity\CheckoutCharge;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CaptureMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('getTestData')]
    public function createWillCreateNewChargeCapturingMessage(
        ?float $amount
    ): void {
        $charge = self::createMock(CheckoutCharge::class);

        $message = CaptureMessage::create($charge, $amount);

        self::assertInstanceOf(CaptureMessage::class, $message);
        self::assertEquals($charge, $message->charge);
        self::assertSame($amount, $message->amount);
    }

    /**
     * @return iterable<array{?float}>
     */
    public static function getTestData(): iterable
    {
        yield [0.0];
        yield [null];
        yield [1500.51];
    }
}
