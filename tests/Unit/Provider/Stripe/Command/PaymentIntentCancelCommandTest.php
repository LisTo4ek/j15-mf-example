<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Command;

use App\Provider\Stripe\Command\PaymentIntentCancelCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentIntentCancelCommandTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentIntentConfirmCommand(): void
    {
        $paymentId = 'test_payment_id';

        $command = PaymentIntentCancelCommand::create($paymentId);

        self::assertInstanceOf(PaymentIntentCancelCommand::class, $command);
        self::assertEquals($paymentId, $command->paymentIntentId);
    }
}
