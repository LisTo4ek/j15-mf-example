<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Handler;

use App\Domain\Checkout\Handler\CheckoutCancelHandler;
use App\Domain\Checkout\Message\CheckoutCancelMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\CheckoutStatusService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Repository\Checkout\CheckoutRepository;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckoutCancelHandlerTest extends TestCase
{
    private CheckoutRepository|MockObject|null $repository = null;
    private CheckoutProcessor|MockObject|null $checkoutProcessor = null;
    private CheckoutStatusService|MockObject|null $statusService = null;
    private ExceptionLogger|MockObject|null $logger = null;
    private ?CheckoutCancelHandler $handler;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = self::createMock(CheckoutRepository::class);
        $this->checkoutProcessor = self::createMock(CheckoutProcessor::class);
        $this->statusService = self::createMock(CheckoutStatusService::class);
        $this->logger = self::createMock(ExceptionLogger::class);
        $this->handler = new CheckoutCancelHandler(
            $this->repository,
            $this->checkoutProcessor,
            $this->statusService,
            $this->logger
        );
    }

    protected function tearDown(): void
    {
        $this->repository = null;
        $this->checkoutProcessor = null;
        $this->statusService = null;
        $this->logger = null;
        $this->handler = null;

        parent::tearDown();
    }

    #[Test]
    public function testInvokeWhenProcessThrowExceptionWillReturnSystemErrorResultStatusAndWriteLog(): void
    {
        $checkout = $this->createCheckout(CheckoutStatus::CREATED);

        $message = $this->createMessage($checkout);

        $this->statusService->expects(self::once())
            ->method('allowedToCancel')
            ->with($checkout)
            ->willReturn(true);

        $this->statusService->expects(self::once())
            ->method('cancel')
            ->with($checkout);

        $this->checkoutProcessor->method('update')
            ->with($checkout)
            ->willThrowException(new \Exception());

        $this->logger->expects(self::once())
            ->method('error');

        $result = $this->handler->handleSync($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertNull($result->getObject());
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->getResultStatus());
    }

    #[Test]
    public function testInvokeWhenValidCheckoutStatusWillSetChargeStatusCanceled(): void
    {
        $checkout = $this->createCheckout(CheckoutStatus::CREATED);

        $message = $this->createMessage($checkout);

        $this->statusService->expects(self::once())
            ->method('allowedToCancel')
            ->with($checkout)
            ->willReturn(true);

        $this->statusService->expects(self::once())
            ->method('cancel')
            ->with($checkout);

        $this->checkoutProcessor->expects(self::once())
            ->method('update')
            ->with($checkout);

        $this->logger->expects(self::never())
            ->method('error');

        $result = $this->handler->handleSync($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
    }

    #[Test]
    public function testInvokeWhenCheckoutStatusIsNotCreatedWillDoNothing(): void
    {
        $checkout = $this->createCheckout(CheckoutStatus::OK);

        $message = $this->createMessage($checkout);

        $this->statusService->expects(self::once())
            ->method('allowedToCancel')
            ->with($checkout)
            ->willReturn(false);


        $this->statusService->expects(self::never())
            ->method('cancel');

        $this->checkoutProcessor->expects(self::never())
            ->method('update');

        $this->logger->expects(self::never())
            ->method('error');

        $result = $this->handler->handleSync($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::VALIDATION_ERROR, $result->getResultStatus());
    }

    private function createCheckout(CheckoutStatus $status = CheckoutStatus::PENDING): Checkout
    {
        $checkout = new Checkout(
            'test_ref_id',
            'test_locale',
            'test_ip',
            'test_agent',
            555.0,
            Currency::USD,
        );

        $checkout->setStatus($status);

        return $checkout;
    }

    private function createMessage(Checkout $checkout): CheckoutCancelMessage
    {
        return CheckoutCancelMessage::create($checkout);
    }
}
