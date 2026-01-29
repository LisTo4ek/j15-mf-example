<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Log\Scrub;

use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Scrub\ApiCardDetailsScrubber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ApiCardDetailsScrubberTest extends TestCase
{
    private ?ApiCardDetailsScrubber $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ApiCardDetailsScrubber();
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
        $request = new LogRequest('', '', [], $value);
        $actual = $this->service->scrubRequest($request);
        self::assertEquals($expected, $actual->body);
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function getData(): iterable
    {
        yield ['', ''];
        yield ['card_details:', 'card_details:'];
        yield ['"card_details": {}', '"card_details": {}'];
        yield [
            '"card_details": {"cardholder_name": "Test Test"}',
            '"card_details": {"cardholder_name": "Test Test"}',
        ];
        yield [
            '"card_details": {"cardholder_name":"Test Test"}',
            '"card_details": {"cardholder_name":"Test Test"}',
        ];
        yield [
            '"card_details": {"cardholder_name": "Test Test", "card_number": "4149454578871234"}',
            '"card_details": {"cardholder_name": "Test Test", "card_number": "***1234"}',
        ];
        yield [
            '"card_details": {"card_exp_month":"09", "card_exp_year": "84"}',
            '"card_details": {"card_exp_month":"***", "card_exp_year": "***"}',
        ];
        yield [
            '"card_details": {"card_security_code":"000"}',
            '"card_details": {"card_security_code":"***"}',
        ];
        yield [
            '"card_details": {"card_number": "36177580677072"}',
            '"card_details": {"card_number": "***7072"}',
        ];
        yield [
            '"card_details": {"card_number": "340000099900051"}',
            '"card_details": {"card_number": "***0051"}',
        ];
        yield [
            '"card_token_details": {"cvv": "0123"}',
            '"card_token_details": {"cvv": "***"}',
        ];
    }
}
