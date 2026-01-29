<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Command;

use App\Provider\Stripe\Command\PaymentMethodCreateCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentMethodCreateCommandTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentMethodCreateCommand(): void
    {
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

        $command = PaymentMethodCreateCommand::create(
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $cardholderName,
            $email,
            $zip,
            $line1,
            $line2,
            $country,
            $city,
            $state
        );

        self::assertInstanceOf(PaymentMethodCreateCommand::class, $command);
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
    }
}
