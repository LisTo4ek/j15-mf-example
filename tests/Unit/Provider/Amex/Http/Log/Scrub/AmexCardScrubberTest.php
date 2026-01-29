<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Amex\Http\Log\Scrub;

use App\Provider\Amex\Http\Log\AmexCardScrubber;
use App\Service\Log\Dto\LogRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class AmexCardScrubberTest extends TestCase
{
    private ?AmexCardScrubber $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AmexCardScrubber();
    }

    protected function tearDown(): void
    {
        $this->service = null;
        parent::tearDown();
    }

    #[Test]
    #[DataProvider('getRequestData')]
    public function testScrubRequest(
        string $value,
        string $expected,
    ): void {
        $request = new LogRequest('', '/test-url', [], $value);
        $actual = $this->service->scrubRequest($request);
        self::assertEquals($expected, $actual->body);
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function getRequestData(): iterable
    {
        yield ['', ''];
        yield ['{"number":"371449635398431"}', '{"number":"****8431"}'];
        yield ['{"securityCode":"1234"}', '{"securityCode":"***"}'];
        yield ['{"securityCode":"123"}', '{"securityCode":"***"}'];
        yield ['{"month":"12"}', '{"month":"**"}'];
        yield ['{"month":"1"}', '{"month":"**"}'];
        yield ['{"year":"2023"}', '{"year":"**"}'];
        yield ['{"year":"25"}', '{"year":"**"}'];
    }
}
