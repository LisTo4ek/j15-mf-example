<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use App\Service\Log\Scrub\AuthorizationHeaderScrubber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class AuthorizationHeaderScrubberTest extends TestCase
{
    private ?AuthorizationHeaderScrubber $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new AuthorizationHeaderScrubber();
    }

    protected function tearDown(): void
    {
        $this->service = null;

        parent::tearDown();
    }

    /**
     * @param array<string, string> $value
     * @param array<string, string> $expected
     */
    #[Test]
    #[DataProvider('getDataHeaders')]
    public function testScrubRequest(
        array $value,
        array $expected,
    ): void {
        $request = new LogRequest('', '', $value, '');
        $actual = $this->service->scrubRequest($request);
        self::assertEquals($expected, $actual->headers);
    }

    /**
     * @param array<string, string> $value
     * @param array<string, string> $expected
     */
    #[Test]
    #[DataProvider('getDataHeaders')]
    public function testScrubResponse(
        array $value,
        array $expected,
    ): void {
        $request = new LogRequest('', '', [], '');
        $response = new LogResponse($request, 0, $value, '');
        $actual = $this->service->scrubResponse($response);
        self::assertEquals($expected, $actual->headers);
    }

    /**
     * @return iterable<array{array<string, string>, array<string, string>}>
     */
    public static function getDataHeaders(): iterable
    {
        yield [[], []];
        yield [['Authorization' => 'Data'], ['Authorization' => '***']];
        yield [['authorization' => 'Data'], ['authorization' => '***']];
        yield [
            ['authorization' => 'Data', 'another_header' => 'Test'],
            ['authorization' => '***', 'another_header' => 'Test'],
        ];
        yield [
            ['authorization1' => 'Data', 'another_header' => 'Test'],
            ['authorization1' => 'Data', 'another_header' => 'Test'],
        ];
    }
}
