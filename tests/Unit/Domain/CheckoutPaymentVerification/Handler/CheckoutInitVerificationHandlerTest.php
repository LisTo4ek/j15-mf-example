<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\CheckoutPaymentVerification\Handler;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationInitDto;
use App\Domain\CheckoutPaymentVerification\Handler\InitVerificationHandler;
use App\Domain\CheckoutPaymentVerification\Message\InitVerificationMessage;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\ClientVerificationStatus;
use App\Entity\Enum\PaymentOption;
use App\Service\Link\VerificationLinkGeneratorService;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckoutInitVerificationHandlerTest extends TestCase
{
    private PaymentVerificationContentStorage|MockObject|null $contentStorage = null;
    private VerificationLinkGeneratorService|MockObject|null $linkGenerator = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->contentStorage = self::createMock(PaymentVerificationContentStorage::class);
        $this->linkGenerator = self::createMock(VerificationLinkGeneratorService::class);
    }

    protected function tearDown(): void
    {
        $this->contentStorage = null;
        $this->linkGenerator = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function invokeWhenCheckoutPaymentAlreadyHaveSuccessClientVerificationWillReturnValidationError(): void
    {
        $payment = self::createMock(CheckoutPayment::class);

        $payment->expects(self::once())
            ->method('getClientVerification')
            ->willReturn(ClientVerificationStatus::SUCCESS);

        $message = $this->createMessage(
            self::createMock(Checkout::class),
            $payment
        );

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::VALIDATION_ERROR, $result->getResultStatus());
        self::assertNull($result->getObject());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function invokeWhenCheckoutNotContainPaymentWithCardOrCardTerminalWillReturnValidationError(): void
    {
        $payment = self::createMock(CheckoutPayment::class);
        $payment->method('getPaymentOption')
            ->willReturn(PaymentOption::POINTS);

        $checkout = self::createMock(Checkout::class);

        $checkout->expects(self::once())
            ->method('getPayments')
            ->willReturn(new ArrayCollection([$payment]));

        $message = $this->createMessage($checkout);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::VALIDATION_ERROR, $result->getResultStatus());
        self::assertNull($result->getObject());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function invokeWillReturnVerificationUrl(): void
    {
        $payment = self::createMock(CheckoutPayment::class);

        $payment->expects(self::once())
            ->method('getId')
            ->willReturn(10);

        $payment->expects(self::once())
            ->method('getClientVerification')
            ->willReturn(null);

        $message = $this->createMessage(
            self::createMock(Checkout::class),
            $payment
        );

        $returnUrl = 'test_return_url';

        $this->contentStorage->expects(self::once())
            ->method('saveContent')
            ->with(
                self::isInstanceOf(PaymentVerificationContentDto::class),
            );

        $this->linkGenerator->expects(self::once())
            ->method('generate')
            ->with(self::isType('string'))
            ->willReturn($returnUrl);

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertInstanceOf(PaymentVerificationInitDto::class, $result->getObject());
        self::assertEquals($returnUrl, $result->getObject()->verificationUrl);
    }

    private function createHandler(): InitVerificationHandler
    {
        return new InitVerificationHandler(
            $this->contentStorage,
            $this->linkGenerator
        );
    }

    private function createMessage(
        Checkout $checkout,
        ?CheckoutPayment $payment = null
    ): InitVerificationMessage {
        return InitVerificationMessage::create($checkout, $payment);
    }
}
