<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Tp;

use App\Provider\Common\Exception\ProviderException;
use App\Provider\Tp\Http\TpClient;
use App\Provider\Tp\Request\TpQueryRequest;
use App\Provider\Tp\Response\TpQueryResponse;
use App\Provider\Tp\TpService;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class TpServiceTest extends TestCase
{
    private TpClient|MockObject|null $tpClient = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->tpClient = self::createMock(TpClient::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->tpClient = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testQueryWhenClientSendOkWillReturnResponse(): void
    {
        $service = $this->createService();
        $request = self::createMock(TpQueryRequest::class);
        $response = self::createMock(TpQueryResponse::class);

        $this->tpClient->expects(self::once())
            ->method('send')
            ->with($request)
            ->willReturn($response);

        $this->logger->expects(self::never())
            ->method('error');

        $result = $service->query($request);

        self::assertSame($response, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testQueryWhenProviderExceptionWillReturnNullAndLogException(): void
    {
        $service = $this->createService();
        $request = self::createMock(TpQueryRequest::class);

        $this->tpClient->expects(self::once())
            ->method('send')
            ->with($request)
            ->willThrowException(new ProviderException('test exception'));

        $this->logger->expects(self::once())
            ->method('error')
            ->with(self::isInstanceOf(ProviderException::class));

        $result = $service->query($request);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testQueryWhenExceptionWillThrowException(): void
    {
        $service = $this->createService();
        $request = self::createMock(TpQueryRequest::class);

        $this->tpClient->expects(self::once())
            ->method('send')
            ->with($request)
            ->willThrowException(new \Exception('test exception'));

        $this->logger->expects(self::never())
            ->method('error');

        $this->expectException(\Exception::class);

        $service->query($request);
    }

    private function createService(): TpService
    {
        return new TpService(
            $this->tpClient,
            $this->logger,
        );
    }
}
