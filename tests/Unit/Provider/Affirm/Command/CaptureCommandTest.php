<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Affirm\Command;

use App\Provider\Affirm\Command\CaptureCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CaptureCommandTest extends TestCase
{
    #[Test]
    public function testCreateWillCreateNewCaptureCommand(): void
    {
        $orderId = 'test_order_id';
        $transactionId = 'test_transaction_id';

        $command = CaptureCommand::create($orderId, $transactionId);

        self::assertInstanceOf(CaptureCommand::class, $command);
        self::assertEquals($orderId, $command->orderId);
        self::assertEquals($transactionId, $command->transactionId);
    }
}
