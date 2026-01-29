<?php

declare(strict_types=1);

namespace App\Tests\Unit\EventListener;

use App\EventListener\ResponseListener;
use App\Service\Log\ApiLogger;
use App\Tests\Helpers\ReflectionPropertyHelper;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;

final class ResponseListenerTest extends TestCase
{
    private ?ResponseListener $service;

    private MockObject|ApiLogger|null $logger;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->logger = self::createMock(ApiLogger::class);
        $this->service = new ResponseListener($this->logger);
    }

    protected function tearDown(): void
    {
        $this->service = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testOnKernelResponseWillBeLogged(): void
    {
        $kernel = self::createMock(HttpKernelInterface::class);

        $request = Request::create('/api/test');

        $response = self::createMock(Response::class);
        ReflectionPropertyHelper::rflSetProperty($response, 'headers', new ResponseHeaderBag());

        $event = new ResponseEvent($kernel, $request, 1, $response);

        $this->logger->expects(self::once())
            ->method('log');

        $this->service->onKernelResponse($event);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testOnKernelResponseWhenNotMasterRequestWillBeNotLogged(): void
    {
        $kernel = self::createMock(HttpKernelInterface::class);

        $request = Request::create('/api/test');
        $response = self::createMock(Response::class);
        $event = new ResponseEvent($kernel, $request, 2, $response);
        $this->logger->expects(self::never())
            ->method('log');

        $this->service->onKernelResponse($event);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testOnKernelResponseWhenHealthCheckWillBeNotLogged(): void
    {
        $kernel = self::createMock(HttpKernelInterface::class);

        $request = Request::create('/health-check');
        $response = self::createMock(Response::class);
        $event = new ResponseEvent($kernel, $request, 1, $response);
        $this->logger->expects(self::never())
            ->method('log');

        $this->service->onKernelResponse($event);
    }
}
