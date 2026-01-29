<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Command;

use App\Provider\Stripe\Command\PaymentIntentCreateCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentIntentCreateCommandTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentIntentCreateCommand(): void
    {
        $transactionId = 'test_transaction_id';
        $amount = 9876.0;
        $currency = 'usd';
        $paymentMethod = 'some_test_id';
        $source = 'test_source';
        $confirm = true;
        $returnUrl = 'test_return_url';
        $offSession = true;
        $request3DS = true;
        $ip = 'test_ip';
        $userAgent = 'test_user_agent';

        $command = PaymentIntentCreateCommand::create(
            $transactionId,
            $amount,
            $currency,
            $paymentMethod,
            $source,
            $confirm,
            $returnUrl,
            $offSession,
            $request3DS,
            $ip,
            $userAgent
        );

        self::assertInstanceOf(PaymentIntentCreateCommand::class, $command);
        self::assertEquals($transactionId, $command->transactionId);
        self::assertEqualsWithDelta($amount, $command->amount, .001);
        self::assertEquals($currency, $command->currency);
        self::assertEquals($paymentMethod, $command->paymentMethod);
        self::assertEquals($source, $command->source);
        self::assertEquals($confirm, $command->confirm);
        self::assertEquals($returnUrl, $command->returnUrl);
        self::assertEquals($offSession, $command->offSession);
        self::assertEquals($request3DS, $command->request3DS);
        self::assertEquals($ip, $command->ip);
        self::assertEquals($userAgent, $command->userAgent);
    }
}
