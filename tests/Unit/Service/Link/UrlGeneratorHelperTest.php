<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Link;

use App\Service\Link\UrlGeneratorHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UrlGeneratorHelperTest extends TestCase
{
    /**
     * @param array<string, string> $parameters
     */
    #[Test]
    #[DataProvider('urlDataProvider')]
    public function testAddParametersWillAddParametersToUrl(
        string $url,
        array $parameters,
        string $expectedUrl
    ): void {
        $result = UrlGeneratorHelper::addParameters($url, $parameters);

        self::assertEquals($expectedUrl, $result);
    }

    /**
     * @return iterable<array{string, array<string, string>, string}>
     */
    public static function urlDataProvider(): iterable
    {
        yield 'http url without query parameters' => [
            'http://business-class.com/',
            ['status' => 'NEW_STATUS'],
            'http://business-class.com/?status=NEW_STATUS',
        ];

        yield 'https url without query parameters' => [
            'https://business-class.com/',
            ['status' => 'NEW_STATUS'],
            'https://business-class.com/?status=NEW_STATUS',
        ];

        yield 'http with www url without query parameters' => [
            'http://www.business-class.com/',
            ['status' => 'NEW_STATUS'],
            'http://www.business-class.com/?status=NEW_STATUS',
        ];

        yield 'https with www url without query parameters' => [
            'https://business-class.com/',
            ['status' => 'NEW_STATUS'],
            'https://business-class.com/?status=NEW_STATUS',
        ];

        yield 'http url with query parameters' => [
            'http://business-class.com/?test=test',
            ['status' => 'NEW_STATUS'],
            'http://business-class.com/?test=test&status=NEW_STATUS',
        ];

        yield 'https url with query parameters' => [
            'https://business-class.com/?test=test',
            ['status' => 'NEW_STATUS'],
            'https://business-class.com/?test=test&status=NEW_STATUS',
        ];

        yield 'http with www url with query parameters' => [
            'http://www.business-class.com/?test=test',
            ['status' => 'NEW_STATUS'],
            'http://www.business-class.com/?test=test&status=NEW_STATUS',
        ];

        yield 'https with www url with query parameters' => [
            'https://business-class.com/?test=test',
            ['status' => 'NEW_STATUS'],
            'https://business-class.com/?test=test&status=NEW_STATUS',
        ];

        yield 'https with url fragment without query parameters' => [
            'https://business-class.com/#test',
            ['status' => 'NEW_STATUS'],
            'https://business-class.com/?status=NEW_STATUS#test',
        ];

        yield 'https with url fragment with query parameters' => [
            'https://business-class.com/?test=test#test',
            ['status' => 'NEW_STATUS'],
            'https://business-class.com/?test=test&status=NEW_STATUS#test',
        ];
    }

    #[Test]
    #[DataProvider('forceHttpsProvider')]
    public function testForceHttps(
        string $url,
        string $expectedUrl,
    ): void {
        $actual = UrlGeneratorHelper::forceHttps($url);

        self::assertEquals($expectedUrl, $actual);
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function forceHttpsProvider(): iterable
    {
        yield ['', ''];
        yield ['http://example.com', 'https://example.com'];
        yield ['https://example.com', 'https://example.com'];
        yield ['http', 'http'];
        yield ['ftp://example.com', 'ftp://example.com'];
    }
}
