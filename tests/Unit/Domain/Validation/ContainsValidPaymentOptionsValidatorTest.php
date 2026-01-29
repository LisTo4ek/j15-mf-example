<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Domain\Validation\ContainsValidPaymentOptions;
use App\Domain\Validation\ContainsValidPaymentOptionsValidator;
use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidPaymentOptionsValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenPaymentOptionsIsNotValidWillAddViolation(): void
    {
        $paymentOptions = [PaymentOption::AFFIRM, PaymentOption::CARD];
        $checkout = self::createMock(Checkout::class);
        $checkout->method('getPaymentOptions')
            ->willReturn([]);

        $value = $this->getValue($paymentOptions);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var MockObject|ContainsValidPaymentOptions $constrain */
        $constrain = $this->getMockBuilder(ContainsValidPaymentOptions::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getRoot')
            ->willReturn(CheckoutUpdateMessage::create($checkout));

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
        $paymentOptions = [PaymentOption::AFFIRM, PaymentOption::CARD];
        $checkout = self::createMock(Checkout::class);
        $checkout->method('getPaymentOptions')
            ->willReturn($paymentOptions);

        $value = $this->getValue($paymentOptions);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidPaymentOptions $constrain */
        $constrain = $this->getMockBuilder(ContainsValidPaymentOptions::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getRoot')
            ->willReturn(CheckoutUpdateMessage::create($checkout));

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsValidPaymentOptionsValidator
    {
        return new ContainsValidPaymentOptionsValidator();
    }

    /**
     * @param array<PaymentOption> $paymentOptions
     *
     * @return array<CheckoutPaymentDto>
     */
    private function getValue(array $paymentOptions): array
    {
        return \array_map(
            function (PaymentOption $paymentOption): CheckoutPaymentDto {
                return CheckoutPaymentDto::create($paymentOption);
            },
            $paymentOptions
        );
    }
}
