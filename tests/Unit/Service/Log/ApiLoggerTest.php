<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Log;

use App\Service\Log\ApiLogger;
use App\Service\Log\Dto\LogRequest;
use App\Service\Log\Dto\LogResponse;
use Monolog\Level;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class ApiLoggerTest extends TestCase
{
    private ?ApiLogger $service;

    private MockObject|LoggerInterface|null $logger;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->logger = self::createMock(LoggerInterface::class);
        $this->service = new ApiLogger($this->logger);
    }

    protected function tearDown(): void
    {
        $this->service = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @param array<string, string> $rqHeaders
     * @param array<string, string> $rsHeaders
     */
    #[Test]
    #[DataProvider('getInfoData')]
    public function testInfoWhenApiRequestWillBeLogged(
        string $method,
        string $url,
        string $message,
        array $rqHeaders,
        array $rsHeaders,
        string $rqBody,
        string $rsBody,
        int $rsStatus,
    ): void {
        $logRq = new LogRequest(
            $method,
            $url,
            $rqHeaders,
            $rqBody
        );

        $logRs = new LogResponse(
            $logRq,
            $rsStatus,
            $rsHeaders,
            $rsBody
        );

        $extra = [
            'request' => [
                'method' => \strtoupper($method),
                'url' => $url,
                'headers' => $rqHeaders,
                'body' => $rqBody,
            ],
            'response' => [
                'status' => $rsStatus,
                'headers' => $rsHeaders,
                'body' => $rsBody,
            ],
        ];

        $this->logger->expects(self::once())
            ->method('log')
            ->with(
                Level::Info,
                self::identicalTo($message),
                self::identicalTo($extra)
            );

        $this->service->log($logRq, $logRs);
    }

    /**
     * @return iterable<array{string, string, string, array<string>, array<string>, string, string, int}>
     */
    public static function getInfoData(): iterable
    {
        yield [
            'get',
            'https://example.com:88/api/test?q=1',
            'https://example.com:88/api/test',
            [],
            [],
            'RQ',
            'RS',
            200,
        ];

        yield [
            'POST',
            '/api/test?q=1',
            '/api/test',
            ['header1' => 'test1'],
            ['header2' => 'test2'],
            'RQ_body',
            '',
            201,
        ];
    }
}
