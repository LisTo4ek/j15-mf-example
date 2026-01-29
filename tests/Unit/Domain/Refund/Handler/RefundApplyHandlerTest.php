<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Refund\Handler;

use App\Domain\Charge\Service\ChargeUpdateService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Refund\Handler\RefundApplyHandler;
use App\Domain\Refund\Message\RefundApplyMessage;
use App\Domain\Refund\Processor\RefundProcessor;
use App\Domain\Refund\Service\Dto\ProviderRefundedDto;
use App\Domain\Refund\Service\RefundApplyService;
use App\Domain\Transaction\Processor\TransactionProcessor;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use App\Entity\Enum\RefundStatus;
use App\Entity\Refund;
use App\Provider\Common\ProviderProcessingStatus;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class RefundApplyHandlerTest extends TestCase
{
    private RefundApplyService|MockObject|null $applyService = null;
    private RefundProcessor|MockObject|null $processor = null;
    private ExceptionLogger|MockObject|null $logger = null;
    private TransactionProcessor|MockObject|null $transactionProcessor;
    private ChargeUpdateService|MockObject|null $chargeUpdateService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->applyService = self::createMock(RefundApplyService::class);
        $this->processor = self::createMock(RefundProcessor::class);
        $this->chargeUpdateService = self::createMock(ChargeUpdateService::class);
        $this->logger = self::createMock(ExceptionLogger::class);
        $this->transactionProcessor = self::createMock(TransactionProcessor::class);
    }

    protected function tearDown(): void
    {
        $this->applyService = null;
        $this->processor = null;
        $this->chargeUpdateService = null;
        $this->logger = null;
        $this->transactionProcessor = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenProviderRefundApplyServiceReturnNullWillReturnSystemErrorResultStatus(): void
    {
        $refund = $this->createRefund();

        $this->applyService->expects(self::once())
            ->method('apply')
            ->with($refund)
            ->willReturn(null);

        $this->chargeUpdateService->expects(self::never())
            ->method('updateCharge');

        $this->processor->expects(self::never())
            ->method('update');

        $this->transactionProcessor->expects(self::never())
            ->method('create');

        $message = $this->createMessage($refund);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals($refund, $result->getObject());
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenProviderRefundApplyServiceReturnFailedStatusWillSetChargeStatusFailed(): void
    {
        $refund = $this->createRefund();

        $dto = ProviderRefundedDto::create(
            ProviderProcessingStatus::FAILED,
            null,
            null
        );

        $this->applyService->expects(self::once())
            ->method('apply')
            ->with($refund)
            ->willReturn($dto);

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge');

        $this->processor->expects(self::once())
            ->method('update')
            ->with($refund);

        $message = $this->createMessage($refund);

        $handler = $this->createHandler();

        $result = $handler($message);

        /** @var Refund $object */
        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Refund::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertEquals(RefundStatus::FAILED, $object->getStatus());
        self::assertNull($object->getProviderRefId());
        self::assertNull($object->getProviderTransactionId());
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('validProviderProcessingStatusDataProvider')]
    public function testInvokeWhenProviderChargeChargingServiceReturnNotFailedStatusWillSetRefundStatusProcessing(
        ProviderProcessingStatus $providerStatus,
        RefundStatus $expectedStatus
    ): void {
        $providerRefId = 'some_id';
        $providerTransactionId = 'trans_id';

        $refund = $this->createRefund();

        $dto = ProviderRefundedDto::create($providerStatus, $providerRefId, $providerTransactionId);

        $this->applyService->expects(self::once())
            ->method('apply')
            ->with($refund)
            ->willReturn($dto);

        $this->chargeUpdateService->expects(self::once())
            ->method('updateCharge');

        $this->processor->expects(self::once())
            ->method('update')
            ->with($refund);

        $message = $this->createMessage($refund);

        $handler = $this->createHandler();

        $result = $handler($message);

        /** @var Refund $object */
        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Refund::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertEquals($expectedStatus, $object->getStatus());
        self::assertEquals($providerRefId, $object->getProviderRefId());
        self::assertEquals($providerTransactionId, $object->getProviderTransactionId());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenProcessThrowExceptionWillReturnSystemErrorResultStatusAndWriteLog(): void
    {
        $refund = $this->createRefund();

        $dto = ProviderRefundedDto::create(ProviderProcessingStatus::PROCESSING, null, null);

        $this->applyService->expects(self::once())
            ->method('apply')
            ->with($refund)
            ->willReturn($dto);

        $this->processor->method('update')
            ->with($refund)
            ->willThrowException(new \Exception());

        $this->logger->expects(self::once())
            ->method('error');

        $message = $this->createMessage($refund);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertNull($result->getObject());
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->getResultStatus());
    }

    /**
     * @return iterable<int, array{ProviderProcessingStatus, RefundStatus}>
     */
    public static function validProviderProcessingStatusDataProvider(): iterable
    {
        yield [
            ProviderProcessingStatus::SUCCEEDED,
            RefundStatus::OK,
        ];

        yield [
            ProviderProcessingStatus::PROCESSING,
            RefundStatus::PENDING,
        ];

        yield [
            ProviderProcessingStatus::CANCELED,
            RefundStatus::PENDING,
        ];

        yield [
            ProviderProcessingStatus::FAILED,
            RefundStatus::FAILED,
        ];
    }

    private function createHandler(): RefundApplyHandler
    {
        return new RefundApplyHandler(
            $this->applyService,
            $this->processor,
            $this->logger,
            $this->transactionProcessor,
            $this->chargeUpdateService,
        );
    }

    /**
     * @throws Exception
     */
    private function createRefund(): Refund
    {
        return new Refund(
            self::createMock(Checkout::class),
            self::createMock(CheckoutCharge::class),
            1234.00,
            Provider::MANUAL
        );
    }

    private function createMessage(Refund $refund): RefundApplyMessage
    {
        return RefundApplyMessage::create($refund);
    }
}
