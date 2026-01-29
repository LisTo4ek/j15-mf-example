<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\CheckoutPaymentVerification\Handler;

use App\Domain\Charge\Service\Void\VoidService;
use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Handler\ConfirmVerificationHandler;
use App\Domain\CheckoutPaymentVerification\Message\ConfirmVerificationMessage;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Dto\VoidResultDto;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\ClientVerificationStatus;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class ConfirmVerificationHandlerTest extends TestCase
{
    private const string CONTENT_ID = 'test_id';

    private VoidService|MockObject|null $voidService = null;
    private PaymentVerificationContentStorage|MockObject|null $contentStorage = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->voidService = self::createMock(VoidService::class);
        $this->contentStorage = self::createMock(PaymentVerificationContentStorage::class);
    }

    protected function tearDown(): void
    {
        $this->voidService = null;
        $this->contentStorage = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenClientVerificationAlreadySuccessWillReturnOkResult(): void
    {
        $checkoutPayment = self::createMock(CheckoutPayment::class);
        $checkoutPayment->expects(self::once())
            ->method('getClientVerification')
            ->willReturn(ClientVerificationStatus::SUCCESS);

        $charge = $this->createCharge($checkoutPayment, CheckoutChargeStatus::AUTHORIZED, 1.00);

        $message = $this->createMessage($charge, 1.00);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenVerifiedFaultWillReturnValidationErrorResult(): void
    {
        $checkoutPayment = self::createMock(CheckoutPayment::class);
        $checkoutPayment->method('getClientVerification')
            ->willReturn(null);

        $charge = $this->createCharge($checkoutPayment, CheckoutChargeStatus::OK, 1.00);

        $message = $this->createMessage($charge, 2.00);

        $checkoutPayment->expects(self::once())
            ->method('setClientVerification')
            ->with(ClientVerificationStatus::FAILED);

        $this->contentStorage->expects(self::once())
            ->method('clearContent')
            ->with(self::CONTENT_ID);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::VALIDATION_ERROR, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenVerifiedSuccessWillReturnOkResult(): void
    {
        $checkoutPayment = self::createMock(CheckoutPayment::class);
        $checkoutPayment->method('getClientVerification')
            ->willReturn(null);

        $charge = $this->createCharge($checkoutPayment, CheckoutChargeStatus::OK, 2.00);

        $message = $this->createMessage($charge, 2.00);

        $checkoutPayment->expects(self::once())
            ->method('setClientVerification')
            ->with(ClientVerificationStatus::SUCCESS);

        $this->contentStorage->expects(self::once())
            ->method('clearContent')
            ->with(self::CONTENT_ID);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenChargeStatusIsAuthorizedWillReturnVoidChargeResult(): void
    {
        $checkoutPayment = self::createMock(CheckoutPayment::class);
        $checkoutPayment->method('getClientVerification')
            ->willReturn(null);

        $charge = $this->createCharge($checkoutPayment, CheckoutChargeStatus::AUTHORIZED, 2.00);
        $message = $this->createMessage($charge, 2.00);
        $dto = VoidResultDto::create();

        $checkoutPayment->method('setClientVerification')
            ->with(ClientVerificationStatus::SUCCESS);

        $this->contentStorage->method('clearContent')
            ->with(self::CONTENT_ID);

        $this->voidService->expects(self::once())
            ->method('void')
            ->with($charge)
            ->willReturn($dto);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
    }

    private function createHandler(): ConfirmVerificationHandler
    {
        return new ConfirmVerificationHandler(
            $this->voidService,
            $this->contentStorage,
        );
    }

    private function createMessage(CheckoutCharge $charge, float $amount): ConfirmVerificationMessage
    {
        return ConfirmVerificationMessage::create(
            $charge,
            PaymentVerificationContentDto::create(self::CONTENT_ID, 1, null, null, null),
            $amount
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(CheckoutPayment $payment, CheckoutChargeStatus $status, float $amount): CheckoutCharge
    {
        $charge = self::createMock(CheckoutCharge::class);
        $charge->method('getAmount')
            ->willReturn($amount);

        $charge->method('getStatus')
            ->willReturn($status);

        $charge->method('getCheckoutPayment')
            ->willReturn($payment);

        return $charge;
    }
}
