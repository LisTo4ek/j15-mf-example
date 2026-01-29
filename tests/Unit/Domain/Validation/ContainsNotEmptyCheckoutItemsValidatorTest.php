<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsNotEmptyCheckoutItems;
use App\Domain\Validation\ContainsNotEmptyCheckoutItemsValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\Enum\CheckoutItemType;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsNotEmptyCheckoutItemsValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenItemsIsEmptyWillAddViolation(): void
    {
        $value = self::createMock(Checkout::class);
        $value->method('getItems')
            ->willReturn(new ArrayCollection());

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsNotEmptyCheckoutItems $constrain */
        $constrain = $this->getMockBuilder(ContainsNotEmptyCheckoutItems::class)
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
    public function testValidateWhenItemsNotEmptyWillNotAddViolation(): void
    {
        $value = self::createMock(Checkout::class);
        $value->method('getItems')
            ->willReturn(new ArrayCollection([new CheckoutItem($value, CheckoutItemType::FLIGHT, 100.0, '')]));

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsNotEmptyCheckoutItems $constrain */
        $constrain = $this->getMockBuilder(ContainsNotEmptyCheckoutItems::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsNotEmptyCheckoutItemsValidator
    {
        return new ContainsNotEmptyCheckoutItemsValidator();
    }
}
