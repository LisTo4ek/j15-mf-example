<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsNotEmptyCheckoutPayments;
use App\Domain\Validation\ContainsNotEmptyCheckoutPaymentsValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsNotEmptyCheckoutPaymentsValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenPaymentsIsEmptyWillAddViolation(): void
    {
        $value = self::createMock(Checkout::class);
        $value->method('getPayments')
            ->willReturn(new ArrayCollection());

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsNotEmptyCheckoutPayments $constrain */
        $constrain = $this->getMockBuilder(ContainsNotEmptyCheckoutPayments::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->with($constrain->message)
            ->willReturn($constraintViolationBuilder);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenPaymentsNotEmptyWillNotAddViolation(): void
    {
        $value = self::createMock(Checkout::class);
        $value->method('getPayments')
            ->willReturn(new ArrayCollection([new CheckoutPayment($value, PaymentOption::POINTS, 100.0)]));

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsNotEmptyCheckoutPayments $constrain */
        $constrain = $this->getMockBuilder(ContainsNotEmptyCheckoutPayments::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsNotEmptyCheckoutPaymentsValidator
    {
        return new ContainsNotEmptyCheckoutPaymentsValidator();
    }
}
