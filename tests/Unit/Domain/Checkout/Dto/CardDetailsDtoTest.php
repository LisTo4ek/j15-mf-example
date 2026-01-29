<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Dto;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Entity\Enum\CryptoProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CardDetailsDtoTest extends TestCase
{
    #[Test]
    public function testCreateWillCreateNewCardDetailsDto(): void
    {
        $cardholderName = 'test_cardholder_name';
        $number = 'test_number';
        $expMonth = 'test_exp_month';
        $expYear = 'test_exp_year';
        $cvv = 'test_cvv';
        $provider = CryptoProvider::PLAIN;

        $result = CardDetailsDto::create(
            $cardholderName,
            $number,
            $expMonth,
            $expYear,
            $cvv,
            $provider
        );

        self::assertInstanceOf(CardDetailsDto::class, $result);
        self::assertEquals($cardholderName, $result->cardholderName);
        self::assertEquals($number, $result->cardNumber);
        self::assertEquals($expMonth, $result->cardExpMonth);
        self::assertEquals($expYear, $result->cardExpYear);
        self::assertEquals($cvv, $result->cardSecurityCode);
        self::assertEquals($provider, $result->cryptoProvider);
    }
}
