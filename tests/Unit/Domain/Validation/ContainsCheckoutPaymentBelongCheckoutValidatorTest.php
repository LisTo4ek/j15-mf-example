<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\CheckoutPaymentVerification\Message\InitVerificationMessage;
use App\Domain\Validation\ContainsCheckoutPaymentBelongCheckout;
use App\Domain\Validation\ContainsCheckoutPaymentBelongCheckoutValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsCheckoutPaymentBelongCheckoutValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenPaymentNotBelongCheckoutValidWillAddViolation(): void
    {
        $checkout = self::createMock(Checkout::class);

        $value = self::createMock(CheckoutPayment::class);
        $value->expects(self::once())
            ->method('getCheckout')
            ->willReturn(self::createMock(Checkout::class));

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsCheckoutPaymentBelongCheckout $constrain */
        $constrain = $this->getMockBuilder(ContainsCheckoutPaymentBelongCheckout::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getRoot')
            ->willReturn(InitVerificationMessage::create($checkout));

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->willReturn($constraintViolationBuilder);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenPaymentBelongCheckoutValidWillAddViolation(): void
    {
        $checkout = self::createMock(Checkout::class);

        $value = self::createMock(CheckoutPayment::class);
        $value->expects(self::once())
            ->method('getCheckout')
            ->willReturn($checkout);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsCheckoutPaymentBelongCheckout $constrain */
        $constrain = $this->getMockBuilder(ContainsCheckoutPaymentBelongCheckout::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getRoot')
            ->willReturn(InitVerificationMessage::create($checkout));

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsCheckoutPaymentBelongCheckoutValidator
    {
        return new ContainsCheckoutPaymentBelongCheckoutValidator();
    }
}
