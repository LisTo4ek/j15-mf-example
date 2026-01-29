<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsExpectedPaymentWithPaymentOptions;
use App\Domain\Validation\ContainsExpectedPaymentWithPaymentOptionsValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsExpectedPaymentWithPaymentOptionsValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenCheckoutContainPaymentWithNotValidPaymentOptionWillAddViolation(): void
    {
        $checkout = self::createMock(Checkout::class);

        $payment = self::createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentOption')
            ->willReturn(PaymentOption::AFFIRM);

        $checkout->expects(self::once())
            ->method('getPayments')
            ->willReturn(new ArrayCollection([$payment]));

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsExpectedPaymentWithPaymentOptions $constrain */
        $constrain = $this->getMockBuilder(ContainsExpectedPaymentWithPaymentOptions::class)
            ->disableOriginalConstructor()
            ->getMock();

        $constrain->expectedPaymentOptions = [PaymentOption::CARD];

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->willReturn($constraintViolationBuilder);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($checkout, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenCheckoutContainPaymentWithValidPaymentOptionWillNotAddViolation(): void
    {
        $checkout = self::createMock(Checkout::class);

        $payment = self::createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentOption')
            ->willReturn(PaymentOption::CARD);

        $checkout->expects(self::once())
            ->method('getPayments')
            ->willReturn(new ArrayCollection([$payment]));

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsExpectedPaymentWithPaymentOptions $constrain */
        $constrain = $this->getMockBuilder(ContainsExpectedPaymentWithPaymentOptions::class)
            ->disableOriginalConstructor()
            ->getMock();

        $constrain->expectedPaymentOptions = [PaymentOption::CARD, PaymentOption::CARD_TERMINAL];

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($checkout, $constrain);
    }

    private function createValidatorFactory(): ContainsExpectedPaymentWithPaymentOptionsValidator
    {
        return new ContainsExpectedPaymentWithPaymentOptionsValidator();
    }
}
