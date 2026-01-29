<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Helper;

use App\Domain\Helper\CardHolderNameHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CardHolderNameHelperTest extends TestCase
{
    #[Test]
    #[DataProvider('getData')]
    public function testExtractFirstnameLastname(
        string $cardholderName,
        array $expected,
    ): void {
        $result = CardHolderNameHelper::extractFirstnameLastname($cardholderName);

        self::assertEquals($expected, $result);
    }

    /**
     * @return iterable<string, array{string, array{string, string}}>
     */
    public static function getData(): iterable
    {
        yield 'single name' => ['John', ['John', 'John']];
        yield 'first and last name' => ['John Doe', ['John', 'Doe']];
        yield 'extra spaces' => ['  John   Doe  ', ['John', 'Doe']];
        yield 'multiple spaces' => ['John    Doe', ['John', 'Doe']];
        yield 'empty string' => ['', ['', '']];
    }
}
