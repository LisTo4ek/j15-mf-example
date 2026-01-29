<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Handler;

use App\Domain\Checkout\Handler\CheckoutChargeHandler;
use App\Domain\Checkout\Message\CheckoutChargeMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\CardValidation\CardValidationInitService;
use App\Domain\Checkout\Service\CheckoutAutoChargeService;
use App\Domain\Checkout\Service\CheckoutPaymentTokenService;
use App\Domain\Checkout\Service\CheckoutStatusService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\PaymentCard;
use App\Entity\PaymentPoints;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckoutChargeHandlerTest extends TestCase
{
    private CheckoutProcessor|MockObject|null $checkoutProcessor = null;
    private CheckoutStatusService|MockObject|null $statusService = null;
    private CardValidationInitService|MockObject|null $cardValidationInitService = null;
    private CheckoutPaymentTokenService|MockObject|null $paymentTokenService = null;
    private ExceptionLogger|MockObject|null $logger = null;
    private CheckoutAutoChargeService|MockObject|null $autoChargeService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->checkoutProcessor = self::createMock(CheckoutProcessor::class);
        $this->statusService = self::createMock(CheckoutStatusService::class);
        $this->cardValidationInitService = self::createMock(CardValidationInitService::class);
        $this->paymentTokenService = self::createMock(CheckoutPaymentTokenService::class);
        $this->logger = self::createMock(ExceptionLogger::class);
        $this->autoChargeService = self::createMock(CheckoutAutoChargeService::class);
    }

    protected function tearDown(): void
    {
        $this->checkoutProcessor = null;
        $this->statusService = null;
        $this->cardValidationInitService = null;
        $this->paymentTokenService = null;
        $this->logger = null;
        $this->autoChargeService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenProcessThrowExceptionWillReturnSystemErrorResultStatusAndWriteLog(): void
    {
        $checkout = $this->createCheckout(true);

        $message = $this->createMessage($checkout);

        $this->checkoutProcessor->method('update')
            ->with($checkout)
            ->willThrowException(new \Exception());

        $this->logger->expects(self::once())
            ->method('error');

        $handler = $this->createHandler();

        $result = $handler($message);

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertNull($result->getObject());
        self::assertEquals(ResultStatus::SYSTEM_ERROR, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenMessageIsValidWillCreateCheckoutCharges(): void
    {
        $checkout = $this->createCheckout();

        new CheckoutPayment(
            $checkout,
            PaymentOption::CARD,
            80.0,
            null,
            self::createMock(PaymentCard::class),
            null,
            null
        );

        new CheckoutPayment(
            $checkout,
            PaymentOption::POINTS,
            20.0,
            null,
            null,
            self::createMock(PaymentPoints::class),
            null
        );

        new CheckoutItem(
            $checkout,
            CheckoutItemType::FLIGHT,
            100.0,
            '',
        );

        $this->cardValidationInitService->expects(self::never())
            ->method('init');

        $this->autoChargeService->expects(self::never())
            ->method('charge');

        $this->statusService->expects(self::once())
            ->method('refresh')
            ->with(self::identicalTo($checkout))
            ->willReturn(CheckoutStatus::INITIALIZED);

        $this->checkoutProcessor->expects(self::once())
            ->method('update')
            ->with(self::identicalTo($checkout));

        $message = $this->createMessage($checkout);

        $handler = $this->createHandler();

        $result = $handler($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertCount(2, $object->getCharges());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenAutoChargeIsTrueWillCallAutoChargeService(): void
    {
        $checkout = $this->createCheckout();

        new CheckoutPayment(
            $checkout,
            PaymentOption::CARD,
            80.0,
            null,
            self::createMock(PaymentCard::class),
            null,
            null
        );

        new CheckoutPayment(
            $checkout,
            PaymentOption::POINTS,
            20.0,
            null,
            null,
            self::createMock(PaymentPoints::class),
            null
        );

        new CheckoutItem(
            $checkout,
            CheckoutItemType::FLIGHT,
            100.0,
            '',
        );

        $this->cardValidationInitService->expects(self::exactly(2))
            ->method('init');

        $this->statusService->expects(self::once())
            ->method('refresh')
            ->with(self::identicalTo($checkout))
            ->willReturn(CheckoutStatus::INITIALIZED);

        $this->checkoutProcessor->expects(self::once())
            ->method('update')
            ->with(self::identicalTo($checkout));

        $this->autoChargeService->expects(self::once())
            ->method('charge')
            ->with(self::identicalTo($checkout));

        $message = $this->createMessage($checkout, true);

        $handler = $this->createHandler();

        $result = $handler($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertCount(2, $object->getCharges());
    }

    /**
     * @throws Exception
     */
    private function createCheckout(
        bool $addRelations = false,
    ): Checkout {
        $amount = 100.0;

        $checkout = new Checkout(
            'test_ref_id',
            'test_locale',
            'test_ip',
            'test_agent',
            $amount,
            Currency::USD,
        );

        $checkout->getAddress()->setLine1('line 1');
        $checkout->getAddress()->setZip('10001');
        $checkout->getAddress()->setState('FL');
        $checkout->getAddress()->setCountry('US');
        $checkout->getAddress()->setCity('Miami');

        $checkout->getContact()->setName('Test');
        $checkout->getContact()->setPhone('+1101111111');
        $checkout->getContact()->setEmail('main@example.com');

        $checkout->setStatus(CheckoutStatus::CREATED);

        if ($addRelations) {
            new CheckoutPayment(
                $checkout,
                PaymentOption::CARD,
                $amount,
                null,
                self::createMock(PaymentCard::class),
                null,
                null
            );

            new CheckoutItem(
                $checkout,
                CheckoutItemType::FLIGHT,
                $amount,
                '',
            );
        }

        return $checkout;
    }

    private function createMessage(Checkout $checkout, bool $auto = false): CheckoutChargeMessage
    {
        return CheckoutChargeMessage::create($checkout, $auto, null);
    }

    private function createHandler(): CheckoutChargeHandler
    {
        return new CheckoutChargeHandler(
            $this->checkoutProcessor,
            $this->statusService,
            $this->autoChargeService,
            $this->cardValidationInitService,
            $this->paymentTokenService,
            $this->logger,
        );
    }
}
