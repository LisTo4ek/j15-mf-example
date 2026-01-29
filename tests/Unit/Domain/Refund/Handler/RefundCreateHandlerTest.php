<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\IdempotencyKey\Dto\IdempotencyKeyCreateDto;
use App\Domain\IdempotencyKey\Service\IdempotencyKeyService;
use App\Domain\Refund\Handler\RefundCreateHandler;
use App\Domain\Refund\Message\RefundCreateMessage;
use App\Domain\Refund\Processor\RefundProcessor;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Refund;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RefundCreateHandlerTest extends TestCase
{
    private RefundProcessor|MockObject|null $processor = null;
    private IdempotencyKeyService|MockObject|null $idempotencyKeyService = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->processor = self::createMock(RefundProcessor::class);
        $this->idempotencyKeyService = self::createMock(IdempotencyKeyService::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->processor = null;
        $this->idempotencyKeyService = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenProcessorThrowExceptionWillWriteLogAndReturnSystemErrorResult(): void
    {
        $message = $this->createMessage();

        $exception = new \Exception();

        $this->processor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(Refund::class))
            ->willThrowException($exception);

        $this->idempotencyKeyService->expects(self::never())
            ->method('create');

        $this->logger->expects(self::once())
            ->method('error')
            ->with($exception);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWillReturnOkResultWithRefund(): void
    {
        $message = $this->createMessage();

        $this->processor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(Refund::class));

        $this->idempotencyKeyService->expects(self::never())
            ->method('create');

        $this->logger->expects(self::never())
            ->method('error');

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertInstanceOf(Refund::class, $result->getObject());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenPassIdempotencyKeyWillCreateIdempotencyKeyEntity(): void
    {
        $message = $this->createMessage(Uuid::v6());

        $this->processor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(Refund::class));

        $this->idempotencyKeyService->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(IdempotencyKeyCreateDto::class));

        $this->logger->expects(self::never())
            ->method('error');

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertInstanceOf(Refund::class, $result->getObject());
    }

    private function createHandler(): RefundCreateHandler
    {
        return new RefundCreateHandler(
            $this->processor,
            $this->idempotencyKeyService,
            $this->logger
        );
    }

    /**
     * @throws Exception
     */
    private function createMessage(?Uuid $idempotencyKey = null): RefundCreateMessage
    {
        return RefundCreateMessage::create(
            self::createMock(Checkout::class),
            self::createMock(CheckoutCharge::class),
            657.99,
            Provider::STRIPE,
            $idempotencyKey
        );
    }
}
