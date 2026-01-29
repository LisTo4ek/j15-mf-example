<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Command;

use App\Entity\Enum\Currency;
use App\Provider\Stripe\Command\PaymentIntentCaptureCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentIntentCaptureCommandTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentIntentCaptureCommand(): void
    {
        $paymentId = 'test_payment_id';
        $transactionId = 'test_transaction_id';
        $amount = 998.47;
        $currency = Currency::EUR->value;

        $command = PaymentIntentCaptureCommand::create($paymentId, $transactionId, $amount, $currency);

        self::assertInstanceOf(PaymentIntentCaptureCommand::class, $command);
        self::assertEquals($paymentId, $command->paymentIntentId);
        self::assertEquals($transactionId, $command->transactionId);
        self::assertEqualsWithDelta($amount, $command->amount, .001);
        self::assertEquals($currency, $command->currency);
    }
}
