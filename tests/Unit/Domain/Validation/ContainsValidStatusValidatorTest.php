<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsValidStatus;
use App\Domain\Validation\ContainsValidStatusValidator;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidStatusValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenStatusNotValidWillAddViolation(): void
    {
        $value = self::createMock(Checkout::class);
        $value->method('getStatus')
            ->willReturn(CheckoutStatus::OK);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var MockObject|ContainsValidStatus $constrain */
        $constrain = $this->getMockBuilder(ContainsValidStatus::class)
            ->disableOriginalConstructor()
            ->getMock();

        $constrain->expectedStatuses = [CheckoutStatus::CANCELED, CheckoutStatus::CREATED];

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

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
    public function testValidateWhenStatusIsValidWillNotAddViolation(): void
    {
        $value = self::createMock(Checkout::class);
        $value->method('getStatus')
            ->willReturn(CheckoutStatus::CREATED);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidStatus $constrain */
        $constrain = $this->getMockBuilder(ContainsValidStatus::class)
            ->disableOriginalConstructor()
            ->getMock();

        $constrain->expectedStatuses = [CheckoutStatus::INITIALIZED, CheckoutStatus::CREATED];

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsValidStatusValidator
    {
        return new ContainsValidStatusValidator();
    }
}
