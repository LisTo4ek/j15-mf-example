<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Http\Log\Scrub;

use App\Provider\Stripe\Http\Log\Scrub\StripeCardScrubber;
use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class StripeCardScrubberTest extends TestCase
{
    private ?StripeCardScrubber $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new StripeCardScrubber();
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
        $request = new LogRequest('', '/payment_intents', [], $value);
        $actual = $this->service->scrubRequest($request);
        self::assertEquals($expected, $actual->body);
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function getRequestData(): iterable
    {
        yield ['', ''];
        yield ['%5Bcard%5D%5Bnumber%5D=1111222233334444', '%5Bcard%5D%5Bnumber%5D=***4444'];
        yield ['%5Bcard%5D%5Bnumber%5D=6799998900000060018', '%5Bcard%5D%5Bnumber%5D=***0018'];
        yield ['%5Bcard%5D%5Bnumber%5D=36177580677072', '%5Bcard%5D%5Bnumber%5D=***7072'];
        yield ['%5Bcard%5D%5Bexp_month%5D=1', '%5Bcard%5D%5Bexp_month%5D=***'];
        yield ['%5Bcard%5D%5Bexp_year%5D=2002', '%5Bcard%5D%5Bexp_year%5D=***'];
        yield ['%5Bcard%5D%5Bcvc%5D=123', '%5Bcard%5D%5Bcvc%5D=***'];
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
            '"card": {"exp_month": "123"}',
            '"card": {"exp_month": "***"}',
        ];
        yield [
            '"card": {"exp_month": 123}',
            '"card": {"exp_month": "***"}',
        ];
        yield [
            '"card": {"exp_year": "2022"}',
            '"card": {"exp_year": "***"}',
        ];
        yield [
            '"card": {"exp_year": 2022}',
            '"card": {"exp_year": "***"}',
        ];
        yield [
            '"card": {"exp_year": "test"}',
            '"card": {"exp_year": "test"}',
        ];
        yield [
            '"test": {"exp_year": 2022}',
            '"test": {"exp_year": 2022}',
        ];
        yield [
            '"card": {"exp_month": 123, "exp_year": 2022}',
            '"card": {"exp_month": "***", "exp_year": "***"}',
        ];
    }
}
