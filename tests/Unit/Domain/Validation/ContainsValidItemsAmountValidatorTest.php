<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Validation\ContainsValidItemsAmount;
use App\Domain\Validation\ContainsValidItemsAmountValidator;
use App\Entity\Enum\CheckoutItemType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidItemsAmountValidatorTest extends TestCase
{
    /**
     * @param array<CheckoutItemDto> $values
     *
     * @throws Exception
     */
    #[Test]
    #[DataProvider('getInvalidItems')]
    public function testValidateWhenItemsAmountIsNotValidWillAddViolation(
        array $values
    ): void {
        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var MockObject|ContainsValidItemsAmount $constrain */
        $constrain = $this->getMockBuilder(ContainsValidItemsAmount::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->willReturn($constraintViolationBuilder);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($values, $constrain);
    }

    /**
     * @param array<CheckoutItemDto> $values
     *
     * @throws Exception
     */
    #[Test]
    #[DataProvider('getValidItems')]
    public function testValidateWhenItemsAmountIsValidWillNotAddViolation(
        array $values
    ): void {
        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidItemsAmount $constrain */
        $constrain = $this->getMockBuilder(ContainsValidItemsAmount::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::never())
            ->method('buildViolation')
            ->willReturn($constraintViolationBuilder);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($values, $constrain);
    }

    /**
     * @return iterable<int, array{array<CheckoutItemDto>}>
     */
    public static function getInvalidItems(): iterable
    {
        $item0 = new CheckoutItemDto(0.0, false, CheckoutItemType::FLIGHT, '');
        $itemP1 = new CheckoutItemDto(10.5, false, CheckoutItemType::FLIGHT, '');
        $itemP2 = new CheckoutItemDto(20.0, false, CheckoutItemType::FLIGHT, '');
        $itemN1 = new CheckoutItemDto(-10.5, false, CheckoutItemType::FLIGHT, '');
        $itemN2 = new CheckoutItemDto(-100.0, false, CheckoutItemType::FLIGHT, '');

        yield [[$item0]];
        yield [[$itemN1]];
        yield [[$itemN2]];
        yield [[$item0, $itemN2]];
        yield [[$itemP1, $itemN1]];
        yield [[$itemP2, $itemN2]];
        yield [[$itemP1, $itemP2, $itemN2]];
    }

    /**
     * @return iterable<int, array{array<CheckoutItemDto>}>
     */
    public static function getValidItems(): iterable
    {
        $item0 = new CheckoutItemDto(0.0, false, CheckoutItemType::FLIGHT, '');
        $itemP1 = new CheckoutItemDto(10.5, false, CheckoutItemType::FLIGHT, '');
        $itemP2 = new CheckoutItemDto(20.0, false, CheckoutItemType::FLIGHT, '');
        $itemN1 = new CheckoutItemDto(-10.5, false, CheckoutItemType::FLIGHT, '');

        yield [[]];
        yield [[$itemP1]];
        yield [[$itemN1, $itemP2]];
        yield [[$item0, $itemP1]];
        yield [[$itemP1, $itemP2, $itemN1]];
    }

    private function createValidatorFactory(): ContainsValidItemsAmountValidator
    {
        return new ContainsValidItemsAmountValidator();
    }
}
