<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Helper;

use App\Provider\Common\Helper\CardholderNameExtractor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CardholderNameExtractorTest extends TestCase
{
    #[Test]
    #[DataProvider('wrongCardholderNameDataProvider')]
    public function testWhenWrongCardholderNameWillReturnArrayWithNullResult(
        ?string $cardholderName
    ): void {
        $result = CardholderNameExtractor::extract($cardholderName);

        self::assertEquals([$cardholderName, $cardholderName], $result);
    }

    #[Test]
    #[DataProvider('validCardholderNameDataProvider')]
    public function testWhenValidCardholderNameWillReturnArrayWithFirstNameLastName(
        string $cardholderName,
        string $expectedFirstName,
        string $expectedLastName,
    ): void {
        $result = CardholderNameExtractor::extract($cardholderName);

        self::assertEquals([$expectedFirstName, $expectedLastName], $result);
    }

    /**
     * @return iterable<array{?string}>
     */
    public static function wrongCardholderNameDataProvider(): iterable
    {
        yield 'with null cardholder name' => [
            null,
        ];

        yield 'with empty cardholder name' => [
            '',
        ];

        yield 'with only one word cardholder name' => [
            'testCardholder',
        ];
    }

    /**
     * @return iterable<array{string, string, string}>
     */
    public static function validCardholderNameDataProvider(): iterable
    {
        $cardholderFirstName = 'testCardholder_First_Name';
        $cardholderLastName = 'testCardholder_Last_Name';

        yield 'with two words' => [
            \sprintf('%s %s', $cardholderFirstName, $cardholderLastName),
            $cardholderFirstName,
            $cardholderLastName,
        ];

        $additionalValue = 'some_value';
        yield 'with more then two words' => [
            \sprintf('%s %s %s', $cardholderFirstName, $cardholderLastName, $additionalValue),
            $cardholderFirstName,
            \sprintf('%s %s', $cardholderLastName, $additionalValue),
        ];
    }
}
