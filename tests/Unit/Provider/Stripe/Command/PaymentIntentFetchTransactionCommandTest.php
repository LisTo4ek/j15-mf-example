<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Command;

use App\Provider\Stripe\Command\PaymentIntentFetchTransactionCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentIntentFetchTransactionCommandTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentIntentFetchTransactionCommand(): void
    {
        $paymentId = 'test_payment_id';

        $command = PaymentIntentFetchTransactionCommand::create($paymentId);

        self::assertInstanceOf(PaymentIntentFetchTransactionCommand::class, $command);
        self::assertEquals($paymentId, $command->paymentIntentId);
    }
}
