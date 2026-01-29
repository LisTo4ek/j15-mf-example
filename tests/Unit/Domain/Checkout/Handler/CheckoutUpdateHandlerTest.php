<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Handler;

use App\Domain\Checkout\Dto\AddressDto;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Dto\ContactDto;
use App\Domain\Checkout\Dto\TripDto;
use App\Domain\Checkout\Handler\CheckoutUpdateHandler;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\CheckoutPaymentDtoService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Service\InMemoryStorage\InMemoryPropertyHelper;
use App\Service\InMemoryStorage\InMemoryStorageService;
use App\Service\Log\ExceptionLogger;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CheckoutUpdateHandlerTest extends TestCase
{
    private CheckoutPaymentDtoService|MockObject|null $dtoService = null;
    private CheckoutProcessor|MockObject|null $checkoutProcessor = null;
    private InMemoryStorageService|MockObject|null $inMemoryStorageService = null;
    private InMemoryPropertyHelper|MockObject|null $inMemoryPropertyHelper = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->dtoService = self::createMock(CheckoutPaymentDtoService::class);
        $this->checkoutProcessor = self::createMock(CheckoutProcessor::class);
        $this->inMemoryStorageService = self::createMock(InMemoryStorageService::class);
        $this->inMemoryPropertyHelper = self::createMock(InMemoryPropertyHelper::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->dtoService = null;
        $this->checkoutProcessor = null;
        $this->inMemoryStorageService = null;
        $this->inMemoryPropertyHelper = null;
        $this->logger = null;

        parent::tearDown();
    }

    #[Test]
    public function testInvokeWhenProcessThrowExceptionWillReturnSystemErrorResultStatusAndWriteLog(): void
    {
        $checkout = $this->createCheckout([PaymentOption::CARD]);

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

    #[Test]
    public function testInvokeWhenValidCheckoutStatusWillUpdateCheckoutChargesAndSetStatusInitialized(): void
    {
        $checkout = $this->createCheckout([PaymentOption::CARD]);

        $message = $this->createMessage($checkout);

        $this->dtoService->expects(self::once())
            ->method('preparePayments')
            ->with($message->payments)
            ->willReturn([]);

        $this->checkoutProcessor->expects(self::once())
            ->method('update')
            ->with($checkout);

        $handler = $this->createHandler();

        $result = $handler($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
    }

    private function createHandler(): CheckoutUpdateHandler
    {
        return new CheckoutUpdateHandler(
            $this->dtoService,
            $this->checkoutProcessor,
            $this->inMemoryStorageService,
            $this->inMemoryPropertyHelper,
            $this->logger
        );
    }

    /**
     * @param array<PaymentOption> $paymentOptions
     */
    private function createCheckout(array $paymentOptions = []): Checkout
    {
        $checkout = new Checkout(
            'test_ref_id',
            'test_locale',
            'test_ip',
            'test_agent',
            555.0,
            Currency::USD,
        );

        $checkout->setStatus(CheckoutStatus::CREATED);
        $checkout->setPaymentOptions($paymentOptions);

        return $checkout;
    }

    private function createMessage(Checkout $checkout): CheckoutUpdateMessage
    {
        return CheckoutUpdateMessage::create(
            checkout: $checkout,
            trip: $this->createTripDto(),
            billingContact: $this->createBillingContactDto(),
            billingAddress: $this->createBillingAddressDto(),
            items: $this->createCheckoutItems(),
            payments: $this->createCheckoutPayments(),
        );
    }

    private function createTripDto(): TripDto
    {
        return new TripDto([]);
    }

    private function createBillingContactDto(): ContactDto
    {
        return new ContactDto('test_name', 'test_phone', 'test_email');
    }

    private function createBillingAddressDto(): AddressDto
    {
        return new AddressDto(
            'test_line1',
            'test_line2',
            'test_city',
            'test_country',
            'test_state',
            'test_zip',
        );
    }

    /**
     * @return array<CheckoutItemDto>
     */
    private function createCheckoutItems(): array
    {
        $dto = new CheckoutItemDto(
            678.0,
            false,
            CheckoutItemType::FLIGHT,
            'test_description',
        );

        return [$dto];
    }

    /**
     * @return array<CheckoutPaymentDto>
     */
    private function createCheckoutPayments(): array
    {
        $dto = CheckoutPaymentDto::create(PaymentOption::CARD, 754.0, null, $this->createCardDetailsDto());

        return [$dto];
    }

    private function createCardDetailsDto(): CardDetailsDto
    {
        return CardDetailsDto::create(
            'test_cardholder_name',
            'test_number',
            'test_exp_month',
            'test_exp_year',
            'test_cvv',
            CryptoProvider::AWS_KMS
        );
    }
}
