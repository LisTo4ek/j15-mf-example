<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api\Mapping;

use App\Api\Mapping\ApiMoneyMapper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ApiMoneyMapperTest extends TestCase
{
    #[Test]
    #[DataProvider('getToApiMoneyData')]
    public function testToApiMoney(float $amount, int $expected): void
    {
        $actual = ApiMoneyMapper::toApiMoney($amount);

        self::assertEquals($expected, $actual);
    }

    #[Test]
    #[DataProvider('getFromApiMoneyData')]
    public function testFromApiMoney(int $amount, float $expected): void
    {
        $actual = ApiMoneyMapper::fromApiMoney($amount);

        self::assertEquals($expected, $actual);
    }

    /**
     * @return iterable<array{float, int}>
     */
    public static function getToApiMoneyData(): iterable
    {
        yield [0.0, 0];
        yield [1.0, 100];
        yield [0.999, 100];
        yield [0.995, 100];
        yield [0.994, 99];
        yield [0.990, 99];
        yield [500.01, 50001];
        yield [-500.01, -50001];
    }

    /**
     * @return iterable<array{int, float}>
     */
    public static function getFromApiMoneyData(): iterable
    {
        yield [0, 0.0];
        yield [100, 1.0];
        yield [99, 0.99];
        yield [50001, 500.01];
        yield [-50001, -500.01];
        yield [12345, 123.45];
        yield [123450, 1234.50];
    }
}
