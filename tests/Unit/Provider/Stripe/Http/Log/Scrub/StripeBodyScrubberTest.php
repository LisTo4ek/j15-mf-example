<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Http\Log\Scrub;

use App\Provider\Stripe\Http\Log\Scrub\StripeBodyScrubber;
use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class StripeBodyScrubberTest extends TestCase
{
    private ?StripeBodyScrubber $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new StripeBodyScrubber();
    }

    protected function tearDown(): void
    {
        $this->service = null;
        parent::tearDown();
    }

    #[Test]
    #[DataProvider('getData')]
    public function testScrubRequest(
        string $value,
        string $expected,
    ): void {
        $request = new LogRequest('', '/payment_intents', [], $value);
        $actualRequest = $this->service->scrubRequest($request);
        self::assertEquals($expected, $actualRequest->body);
    }

    #[Test]
    #[DataProvider('getData')]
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
    public static function getData(): iterable
    {
        yield ['', ''];
        yield [
            '{"some_field_1":"v1","client_secret":"pi_l8E_secret_kRa3", "some_field_2":"v2"}',
            '{"some_field_1":"v1","client_secret":"***", "some_field_2":"v2"}',
        ];
        yield [
            '{"redirect:{"url":"https://ex.com?payment_intent_client_secret=aBc12D"}}',
            '{"redirect:{"url":"https://ex.com?payment_intent_client_secret=---"}}',
        ];
    }
}
