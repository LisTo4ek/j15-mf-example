<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\NetBanx\Command;

use App\Provider\NetBanx\Command\PaymentCommand;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentCommandTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentCommand(): void
    {
        $amount = 101.01;
        $currency = 'test_currency';
        $merchantRefNumber = 'test_merchant_ref_number';
        $number = 'test_number';
        $expMonth = 'test_month';
        $expYear = 'test_expYear';
        $cvv = 'test_cvv';
        $cardholderName = 'test_cardholderName';
        $email = 'test_email';
        $zip = 'test_zip';
        $line1 = 'test_line1';
        $country = 'test_country';
        $city = 'test_city';
        $state = 'test_state';

        $result = PaymentCommand::create(
            $amount,
            $currency,
            $merchantRefNumber,
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $cardholderName,
            $zip,
            $country,
            $state,
            $city,
            $line1,
            $email
        );

        self::assertInstanceOf(PaymentCommand::class, $result);
        self::assertEquals($amount, $result->amount);
        self::assertEquals($currency, $result->currency);
        self::assertEquals($merchantRefNumber, $result->merchantRefNumber);
        self::assertEquals($number, $result->number);
        self::assertEquals($expMonth, $result->expMonth);
        self::assertEquals($expYear, $result->expYear);
        self::assertEquals($cvv, $result->cvv);
        self::assertEquals($cardholderName, $result->cardholderName);
        self::assertEquals($email, $result->email);
        self::assertEquals($zip, $result->zip);
        self::assertEquals($line1, $result->line1);
        self::assertEquals($country, $result->country);
        self::assertEquals($city, $result->city);
        self::assertEquals($state, $result->state);
    }
}
