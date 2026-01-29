<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\TotalProcessing\Http\Log\Scrub;

use App\Provider\TotalProcessing\Http\Log\Scrub\TotalProcessingCardScrubber;
use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TotalProcessingCardScrubberTest extends TestCase
{
    private ?TotalProcessingCardScrubber $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new TotalProcessingCardScrubber();
    }

    protected function tearDown(): void
    {
        $this->service = null;
        parent::tearDown();
    }

    #[Test]
    public function testScrubRequestWhenNotPaymentMethodWillNotModifyRequest(): void
    {
        $request = new LogRequest('', '/test', [], '');
        $actual = $this->service->scrubRequest($request);

        self::assertSame($request, $actual);
    }

    #[Test]
    #[DataProvider('getRequestData')]
    public function testScrubRequest(
        string $value,
        string $expected,
    ): void {
        $request = new LogRequest('POST', '/payments', [], $value);
        $actual = $this->service->scrubRequest($request);
        self::assertEquals($expected, $actual->body);
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function getRequestData(): iterable
    {
        yield ['', ''];
        yield ['card.number=1111222233334444', 'card.number=***4444'];
        yield ['card.expiryMonth=1', 'card.expiryMonth=***'];
        yield ['card.expiryYear=2002', 'card.expiryYear=***'];
        yield ['card.cvv=123', 'card.cvv=***'];
    }

    public function testScrubResponseWhenNotCardWillNotModifyResponse(): void
    {
        $request = new LogRequest('', '', [], '');
        $response = new LogResponse($request, 0, [], 'test');
        $actual = $this->service->scrubResponse($response);

        self::assertSame($response, $actual);
    }

    #[Test]
    #[DataProvider('getResponseData')]
    public function testScrubResponse(
        string $value,
        string $expected,
    ): void {
        $request = new LogRequest('', '', [], '');
        $response = new LogResponse($request, 0, [], $value);
        $actual = $this->service->scrubResponse($response);
        self::assertEquals($expected, $actual->body);
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function getResponseData(): iterable
    {
        yield ['', ''];
        yield ['card:', 'card:'];
        yield ['"card": {}', '"card": {}'];
        yield [
            '"card": {"expiryMonth": "123"}',
            '"card": {"expiryMonth": "***"}',
        ];
        yield [
            '"card": {"expiryMonth": 123}',
            '"card": {"expiryMonth": "***"}',
        ];
        yield [
            '"card": {"expiryYear": "2022"}',
            '"card": {"expiryYear": "***"}',
        ];
        yield [
            '"card": {"expiryYear": 2022}',
            '"card": {"expiryYear": "***"}',
        ];
        yield [
            '"card": {"expiryYear": "test"}',
            '"card": {"expiryYear": "test"}',
        ];
        yield [
            '"test": {"expiryYear": 2022}',
            '"test": {"expiryYear": 2022}',
        ];
        yield [
            '"card": {"expiryMonth": 123, "expiryYear": 2022}',
            '"card": {"expiryMonth": "***", "expiryYear": "***"}',
        ];
    }
}
