<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsExpectedPaymentOptions;
use App\Domain\Validation\ContainsExpectedPaymentOptionsValidator;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsExpectedPaymentOptionsValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenPaymentOptionNotValidWillAddViolation(): void
    {
        $value = self::createMock(CheckoutPayment::class);
        $value->method('getPaymentOption')
            ->willReturn(PaymentOption::AFFIRM);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsExpectedPaymentOptions $constrain */
        $constrain = $this->getMockBuilder(ContainsExpectedPaymentOptions::class)
            ->disableOriginalConstructor()
            ->getMock();

        $constrain->expectedPaymentOptions = [PaymentOption::CARD, PaymentOption::CARD_TERMINAL];

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);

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
    public function testValidateWhenPaymentOptionsIsValidWillNotAddViolation(): void
    {
        $value = self::createMock(CheckoutPayment::class);
        $value->method('getPaymentOption')
            ->willReturn(PaymentOption::CARD);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsExpectedPaymentOptions $constrain */
        $constrain = $this->getMockBuilder(ContainsExpectedPaymentOptions::class)
            ->disableOriginalConstructor()
            ->getMock();

        $constrain->expectedPaymentOptions = [PaymentOption::CARD, PaymentOption::CARD_TERMINAL];

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsExpectedPaymentOptionsValidator
    {
        return new ContainsExpectedPaymentOptionsValidator();
    }
}
