<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsNotEmptyCheckoutCharges;
use App\Domain\Validation\ContainsNotEmptyCheckoutChargesValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\Provider;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsNotEmptyCheckoutChargesValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenChargesIsEmptyWillAddViolation(): void
    {
        $value = self::createMock(Checkout::class);
        $value->method('getCharges')
            ->willReturn(new ArrayCollection());

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsNotEmptyCheckoutCharges $constrain */
        $constrain = $this->getMockBuilder(ContainsNotEmptyCheckoutCharges::class)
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
    public function testValidateWhenChargesNotEmptyWillNotAddViolation(): void
    {
        $value = self::createMock(Checkout::class);
        $value->method('getCharges')
            ->willReturn(
                new ArrayCollection(
                    elements: [
                        new CheckoutCharge(
                            self::createMock(CheckoutPayment::class),
                            999.99,
                            Provider::STRIPE
                        ),
                    ]
                )
            );

        $constraintViolationBuilder = $this->createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsNotEmptyCheckoutCharges $constrain */
        $constrain = $this->getMockBuilder(ContainsNotEmptyCheckoutCharges::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsNotEmptyCheckoutChargesValidator
    {
        return new ContainsNotEmptyCheckoutChargesValidator();
    }
}
