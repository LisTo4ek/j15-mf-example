<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Helper;

use App\Domain\Helper\ZipFilter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ZipFilterTest extends TestCase
{
    #[Test]
    #[DataProvider('getData')]
    public function testFilter(
        string $value,
        string $expected,
    ): void {
        $result = ZipFilter::filter($value);

        self::assertEquals($expected, $result);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function getData(): iterable
    {
        yield 'empty' => ['', ''];
        yield 'short' => ['12345', '12345'];
        yield 'long' => ['12345678901234567890', '1234567890'];
        yield 'mixed' => ['12345abcde', '12345ABCDE'];
        yield 'trimmed' => [' 12345 aBcde', '12345 ABCD'];
    }
}
