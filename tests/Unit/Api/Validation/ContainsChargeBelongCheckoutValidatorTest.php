<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api\Validation;

use App\Api\Request\ApiAdminRefundCreateRequest;
use App\Api\Validation\ContainsChargeBelongCheckout;
use App\Api\Validation\ContainsChargeBelongCheckoutValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Repository\Checkout\CheckoutRepository;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsChargeBelongCheckoutValidatorTest extends TestCase
{
    private const string CHECKOUT_ID = '5af86fbf-a2c2-4708-bed3-c5a568d36202';
    private const int CHARGE_ID = 9659;

    private CheckoutRepository|MockObject|null $repository = null;
    private CheckoutChargeRepository|MockObject|null $chargeRepository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = self::createMock(CheckoutRepository::class);
        $this->chargeRepository = self::createMock(CheckoutChargeRepository::class);
    }

    protected function tearDown(): void
    {
        $this->repository = null;
        $this->chargeRepository = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenChargeWithValueIdNotExistWillNotAddViolation(): void
    {
        $value = self::CHARGE_ID;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsChargeBelongCheckout $constrain */
        $constrain = $this->getMockBuilder(ContainsChargeBelongCheckout::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('getRoot')
            ->willReturn($this->createRequest());

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $this->repository->expects(self::once())
            ->method('find')
            ->with(self::CHECKOUT_ID)
            ->willReturn(self::createMock(Checkout::class));

        $this->chargeRepository->expects(self::once())
            ->method('find')
            ->with(self::CHARGE_ID)
            ->willReturn(null);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenCheckoutNotExistWillNotAddViolation(): void
    {
        $value = self::CHARGE_ID;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsChargeBelongCheckout $constrain */
        $constrain = $this->getMockBuilder(ContainsChargeBelongCheckout::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('getRoot')
            ->willReturn($this->createRequest());

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $this->repository->expects(self::once())
            ->method('find')
            ->with(self::CHECKOUT_ID)
            ->willReturn(null);

        $this->chargeRepository->expects(self::once())
            ->method('find')
            ->with(self::CHARGE_ID)
            ->willReturn(self::createMock(CheckoutCharge::class));

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenChargeBelongCheckoutWillNotAddViolation(): void
    {
        $value = self::CHARGE_ID;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsChargeBelongCheckout $constrain */
        $constrain = $this->getMockBuilder(ContainsChargeBelongCheckout::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('getRoot')
            ->willReturn($this->createRequest());

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $checkout = self::createMock(Checkout::class);

        $this->repository->expects(self::once())
            ->method('find')
            ->with(self::CHECKOUT_ID)
            ->willReturn($checkout);

        $charge = self::createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('getCheckout')
            ->willReturn($checkout);

        $this->chargeRepository->expects(self::once())
            ->method('find')
            ->with(self::CHARGE_ID)
            ->willReturn($charge);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenChargeNotBelongCheckoutWillNotAddViolation(): void
    {
        $value = self::CHARGE_ID;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsChargeBelongCheckout $constrain */
        $constrain = $this->getMockBuilder(ContainsChargeBelongCheckout::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('getRoot')
            ->willReturn($this->createRequest());

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $checkout = self::createMock(Checkout::class);

        $this->repository->expects(self::once())
            ->method('find')
            ->with(self::CHECKOUT_ID)
            ->willReturn($checkout);

        $charge = self::createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('getCheckout')
            ->willReturn($this->createMock(Checkout::class));

        $this->chargeRepository->expects(self::once())
            ->method('find')
            ->with(self::CHARGE_ID)
            ->willReturn($charge);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsChargeBelongCheckoutValidator
    {
        return new ContainsChargeBelongCheckoutValidator(
            $this->repository,
            $this->chargeRepository
        );
    }

    private function createRequest(): ApiAdminRefundCreateRequest
    {
        $request = new ApiAdminRefundCreateRequest();
        $request->chargeId = (string) self::CHARGE_ID;
        $request->checkoutId = self::CHECKOUT_ID;

        return $request;
    }
}
