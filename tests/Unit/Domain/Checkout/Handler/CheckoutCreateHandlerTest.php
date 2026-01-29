<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Handler;

use App\Domain\Checkout\Dto\AddressDto;
use App\Domain\Checkout\Dto\CheckoutCreateDto;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\ContactDto;
use App\Domain\Checkout\Dto\TripDto;
use App\Domain\Checkout\Handler\CheckoutCreateHandler;
use App\Domain\Checkout\Message\CheckoutCreateMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Customer\Dto\CustomerDto;
use App\Domain\Customer\Processor\CustomerProcessor;
use App\Domain\IdempotencyKey\Dto\IdempotencyKeyCreateDto;
use App\Domain\IdempotencyKey\Service\IdempotencyKeyService;
use App\Entity\Checkout;
use App\Entity\Customer;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Repository\Customer\CustomerRepository;
use App\Repository\Customer\Query\CustomerDoctrineMutator;
use App\Service\Log\ExceptionLogger;
use Doctrine\ORM\NonUniqueResultException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CheckoutCreateHandlerTest extends TestCase
{
    private const string CUSTOMER_ID = 'test_customer_id';

    private CheckoutProcessor|MockObject|null $checkoutProcessor = null;
    private CustomerRepository|MockObject|null $customerRepository = null;
    private CustomerProcessor|MockObject|null $customerProcessor = null;
    private CheckoutPaymentOptionsService|MockObject|null $paymentOptionsService = null;
    private IdempotencyKeyService|MockObject|null $idempotencyKeyService = null;
    private ExceptionLogger|MockObject|null $logger = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->checkoutProcessor = self::createMock(CheckoutProcessor::class);
        $this->customerRepository = self::createMock(CustomerRepository::class);
        $this->customerProcessor = self::createMock(CustomerProcessor::class);
        $this->paymentOptionsService = self::createMock(CheckoutPaymentOptionsService::class);
        $this->idempotencyKeyService = self::createMock(IdempotencyKeyService::class);
        $this->logger = self::createMock(ExceptionLogger::class);
    }

    protected function tearDown(): void
    {
        $this->checkoutProcessor = null;
        $this->customerRepository = null;
        $this->customerProcessor = null;
        $this->paymentOptionsService = null;
        $this->idempotencyKeyService = null;
        $this->logger = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenProcessThrowExceptionWillReturnSystemErrorResultStatusAndWriteLog(): void
    {
        $mutator = self::createMock(CustomerDoctrineMutator::class);

        $mutator->method('withExternalId')
            ->with(self::CUSTOMER_ID)
            ->willReturn($mutator);

        $this->customerRepository->method('buildMutator')
            ->willReturn($mutator);

        $this->customerRepository->method('fetchOne')
            ->with($mutator)
            ->willThrowException(new NonUniqueResultException());

        $this->logger->expects(self::once())
            ->method('error');

        $message = $this->createMessage();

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
    public function testInvokeWhenCustomerNotExistWillCreateNewCustomer(): void
    {
        $mutator = self::createMock(CustomerDoctrineMutator::class);

        $mutator->expects(self::once())
            ->method('withExternalId')
            ->with(self::CUSTOMER_ID)
            ->willReturn($mutator);

        $this->customerRepository->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $this->customerRepository->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn(null);

        $this->customerProcessor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(Customer::class));

        $paymentsOptions = [PaymentOption::CARD, PaymentOption::POINTS];

        $this->paymentOptionsService->expects(self::once())
            ->method('determine')
            ->with(self::isInstanceOf(Checkout::class))
            ->willReturn($paymentsOptions);

        $this->checkoutProcessor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(Checkout::class));

        $this->idempotencyKeyService->expects(self::never())
            ->method('create');

        $message = $this->createMessage();

        $handler = $this->createHandler();

        $result = $handler($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenCustomerAlreadyExistWillUseExistCustomer(): void
    {
        $mutator = self::createMock(CustomerDoctrineMutator::class);

        $mutator->expects(self::once())
            ->method('withExternalId')
            ->with(self::CUSTOMER_ID)
            ->willReturn($mutator);

        $this->customerRepository->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $customer = self::createMock(Customer::class);

        $this->customerRepository->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn($customer);

        $this->customerProcessor->expects(self::never())
            ->method('create');

        $paymentsOptions = [PaymentOption::CARD, PaymentOption::POINTS];

        $this->paymentOptionsService->expects(self::once())
            ->method('determine')
            ->with(self::isInstanceOf(Checkout::class))
            ->willReturn($paymentsOptions);

        $this->checkoutProcessor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(Checkout::class));

        $this->idempotencyKeyService->expects(self::never())
            ->method('create');

        $message = $this->createMessage();

        $handler = $this->createHandler();

        $result = $handler($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
        self::assertEquals($customer, $object->getCustomer());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenNoPaymentOptionsWillResultValidationError(): void
    {
        $mutator = self::createMock(CustomerDoctrineMutator::class);

        $mutator->expects(self::once())
            ->method('withExternalId')
            ->with(self::CUSTOMER_ID)
            ->willReturn($mutator);

        $this->customerRepository->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $customer = self::createMock(Customer::class);

        $this->customerRepository->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn($customer);

        $paymentsOptions = [];

        $this->paymentOptionsService->expects(self::once())
            ->method('determine')
            ->with(self::isInstanceOf(Checkout::class))
            ->willReturn($paymentsOptions);

        $this->checkoutProcessor->expects(self::never())
            ->method('create');

        $this->idempotencyKeyService->expects(self::never())
            ->method('create');

        $message = $this->createMessage();

        $handler = $this->createHandler();

        $result = $handler($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::VALIDATION_ERROR, $result->getResultStatus());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInvokeWhenPassIdempotencyKeyWillCreateIdempotencyEntity(): void
    {
        $mutator = self::createMock(CustomerDoctrineMutator::class);

        $mutator->expects(self::once())
            ->method('withExternalId')
            ->with(self::CUSTOMER_ID)
            ->willReturn($mutator);

        $this->customerRepository->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $this->customerRepository->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn(null);

        $this->customerProcessor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(Customer::class));

        $paymentsOptions = [PaymentOption::CARD, PaymentOption::POINTS];

        $this->paymentOptionsService->expects(self::once())
            ->method('determine')
            ->with(self::isInstanceOf(Checkout::class))
            ->willReturn($paymentsOptions);

        $this->checkoutProcessor->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(Checkout::class));

        $this->idempotencyKeyService->expects(self::once())
            ->method('create')
            ->with(self::isInstanceOf(IdempotencyKeyCreateDto::class));

        $message = $this->createMessage(Uuid::v6());

        $handler = $this->createHandler();

        $result = $handler($message);

        $object = $result->getObject();

        self::assertInstanceOf(HandlerResultDto::class, $result);
        self::assertInstanceOf(Checkout::class, $object);
        self::assertEquals(ResultStatus::OK, $result->getResultStatus());
    }

    private function createHandler(): CheckoutCreateHandler
    {
        return new CheckoutCreateHandler(
            $this->checkoutProcessor,
            $this->customerRepository,
            $this->customerProcessor,
            $this->paymentOptionsService,
            $this->idempotencyKeyService,
            $this->logger
        );
    }

    private function createMessage(?Uuid $idempotencyKey = null): CheckoutCreateMessage
    {
        return new CheckoutCreateMessage(
            $this->createCheckoutCreateDto(),
            $this->createCustomerDto(),
            $this->createTripDto(),
            $this->createBillingContactDto(),
            $this->createBillingAddressDto(),
            $this->createCheckoutItems(),
            $idempotencyKey
        );
    }

    private function createCheckoutCreateDto(): CheckoutCreateDto
    {
        return new CheckoutCreateDto(
            'some_ref_id',
            CheckoutFlowType::B2B,
            true,
            'ua_UA',
            'some_ip',
            'some_user_agent',
            9999.0,
            Currency::EUR,
            'some_pq_id'
        );
    }

    private function createCustomerDto(): CustomerDto
    {
        return new CustomerDto(self::CUSTOMER_ID);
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
            'test_zip'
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
}
