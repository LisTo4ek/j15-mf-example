<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Affirm\Command;

use App\Provider\Affirm\Command\PaymentCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentCommandTest extends TestCase
{
    #[Test]
    public function testCreateWillCreateNewPaymentCommand(): void
    {
        $amount = 998.0;
        $currency = 'UAH';
        $checkoutId = 'test_checkout_id';
        $orderId = 'test_order_id';

        $command = PaymentCommand::create($amount, $currency, $checkoutId, $orderId, $orderId);

        self::assertInstanceOf(PaymentCommand::class, $command);
        self::assertEqualsWithDelta($amount, $command->amount, .001);
        self::assertEquals($currency, $command->currency);
        self::assertEquals($checkoutId, $command->checkoutId);
        self::assertEquals($orderId, $command->orderId);
    }
}
