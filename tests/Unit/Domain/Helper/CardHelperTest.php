<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Helper;

use App\Domain\Helper\CardHelper;
use App\Entity\Enum\CardBrand;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CardHelperTest extends TestCase
{
    #[Test]
    #[DataProvider('cardBrandDataProvider')]
    public function testRecognizeBrandWillReturnCardBrand(
        string $number,
        CardBrand $brand
    ): void {
        $result = CardHelper::recognizeBrand($number);

        self::assertEquals($brand, $result);
    }

    #[Test]
    #[DataProvider('cardNumberDataProvider')]
    public function testGetLast4NumberWillReturnLast4Number(
        string $number,
        string $last4Number
    ): void {
        $result = CardHelper::getLast4Number($number);

        self::assertEquals($last4Number, $result);
    }

    /**
     * @return iterable<string, array{string, CardBrand}>
     */
    public static function cardBrandDataProvider(): iterable
    {
        yield 'Visa' => [
            '4242424242424242',
            CardBrand::VISA,
        ];

        yield 'Visa 2' => [
            '4012001037141112',
            CardBrand::VISA,
        ];

        yield 'Visa (debit)' => [
            '4000056655665556',
            CardBrand::VISA,
        ];

        yield 'Mastercard' => [
            '5555555555554444',
            CardBrand::MASTERCARD,
        ];

        yield 'Mastercard 2' => [
            '5567269875679677',
            CardBrand::MASTERCARD,
        ];

        yield 'Mastercard (2-series)' => [
            '2223003122003222',
            CardBrand::MASTERCARD,
        ];

        yield 'Mastercard (debit)' => [
            '5200828282828210',
            CardBrand::MASTERCARD,
        ];

        yield 'Mastercard (prepaid)' => [
            '5105105105105100',
            CardBrand::MASTERCARD,
        ];

        yield 'American Express' => [
            '378282246310005',
            CardBrand::AMEX,
        ];

        yield 'American Express 2' => [
            '371449635398431',
            CardBrand::AMEX,
        ];

        yield 'American Express 3' => [
            '341111597242513',
            CardBrand::AMEX,
        ];

        yield 'Discover' => [
            '6011111111111117',
            CardBrand::DISCOVER,
        ];

        yield 'Discover 2' => [
            '6011000990139424',
            CardBrand::DISCOVER,
        ];

        yield 'Discover 3' => [
            '6011000100000003',
            CardBrand::DISCOVER,
        ];

        yield 'Discover (debit)' => [
            '6011981111111113',
            CardBrand::DISCOVER,
        ];

        yield 'Diners Club' => [
            '36000100123056',
            CardBrand::DINERS_CLUB,
        ];

        yield 'Diners Club 2' => [
            '36000100123064',
            CardBrand::DINERS_CLUB,
        ];

        yield 'Diners Club (14-digit card)' => [
            '36227206271667',
            CardBrand::DINERS_CLUB,
        ];

        yield 'JCB' => [
            '3566002020360505',
            CardBrand::JCB,
        ];

        yield 'UnionPay' => [
            '6200000000000005',
            CardBrand::UNION_PAY,
        ];
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function cardNumberDataProvider(): iterable
    {
        yield 'Visa' => [
            '4242424242424242',
            '4242',
        ];

        yield 'Mastercard' => [
            '5555555555554444',
            '4444',
        ];

        yield 'American Express' => [
            '378282246310005',
            '0005',
        ];

        yield 'Discover' => [
            '6011111111111117',
            '1117',
        ];

        yield 'Diners Club' => [
            '36000100123056',
            '3056',
        ];

        yield 'JCB' => [
            '3566002020360505',
            '0505',
        ];

        yield 'UnionPay' => [
            '6200000000000005',
            '0005',
        ];
    }
}
