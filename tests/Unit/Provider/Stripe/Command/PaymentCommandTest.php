<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Command;

use App\Provider\Stripe\Command\PaymentCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentCommandTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentCommand(): void
    {
        $transactionId = 'test_transaction_id';
        $amount = 9876.0;
        $currency = 'usd';
        $cardholderName = 'TestName TestLastName';
        $number = '123456789012';
        $expMonth = '06';
        $expYear = '25';
        $cvv = '123';
        $email = 'test_email';
        $zip = '12345';
        $line1 = 'test_line1';
        $line2 = 'test_line2';
        $country = 'test_country';
        $city = 'test_city';
        $state = 'test_state';
        $ip = 'test_ip';
        $userAgent = 'test_user_agent';

        $command = PaymentCommand::create(
            false,
            $transactionId,
            $amount,
            $currency,
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $cardholderName,
            false,
            $email,
            $zip,
            $line1,
            $line2,
            $country,
            $city,
            $state,
            $ip,
            $userAgent
        );

        self::assertInstanceOf(PaymentCommand::class, $command);
        self::assertEquals($transactionId, $command->transactionId);
        self::assertEqualsWithDelta($amount, $command->amount, .001);
        self::assertEquals($currency, $command->currency);
        self::assertEquals($cardholderName, $command->cardholderName);
        self::assertEquals($number, $command->number);
        self::assertEquals($expMonth, $command->expMonth);
        self::assertEquals($expYear, $command->expYear);
        self::assertEquals($cvv, $command->cvv);
        self::assertEquals($email, $command->email);
        self::assertEquals($zip, $command->zip);
        self::assertEquals($line1, $command->line1);
        self::assertEquals($line2, $command->line2);
        self::assertEquals($country, $command->country);
        self::assertEquals($city, $command->city);
        self::assertEquals($state, $command->state);
        self::assertEquals($ip, $command->ip);
        self::assertEquals($userAgent, $command->userAgent);
    }
}
