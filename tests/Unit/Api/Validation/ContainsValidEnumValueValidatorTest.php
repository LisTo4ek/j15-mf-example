<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api\Validation;

use App\Api\Validation\ContainsValidEnumValue;
use App\Api\Validation\ContainsValidEnumValueValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidEnumValueValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('getInvalidEnumData')]
    public function testValidateWhenEnumIsInvalidWillAddViolation(
        string $enum,
        string|int $value,
        string $message
    ): void {
        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsValidEnumValue $constrain */
        $constrain = $this->getMockBuilder(ContainsValidEnumValue::class)
            ->disableOriginalConstructor()
            ->getMock();

        $constrain->enumClass = $enum;

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->with($message)
            ->willReturn($constraintViolationBuilder);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('getValidEnumData')]
    public function testValidateWhenEnumIsValidWillNotAddViolation(
        string $enum,
        string|int $value,
    ): void {
        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsValidEnumValue $constrain */
        $constrain = $this->getMockBuilder(ContainsValidEnumValue::class)
            ->disableOriginalConstructor()
            ->getMock();

        $constrain->enumClass = $enum;

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @return iterable<array{0: string, 1: int|string, 2: string}>
     */
    public static function getInvalidEnumData(): iterable
    {
        yield [
            TestUnitEnum::class,
            'CASE',
            'Invalid value. Supported values: CASE_1,CASE_2.',
        ];

        yield [
            TestUnitEnum::class,
            1,
            'Invalid value. Supported values: CASE_1,CASE_2.',
        ];

        yield [
            TestBackedStringEnum::class,
            'CASE',
            'Invalid value. Supported values: CASE_1,CS.',
        ];

        yield [
            TestBackedStringEnum::class,
            1,
            'Invalid value. Supported values: CASE_1,CS.',
        ];

        yield [
            TestBackedIntEnum::class,
            'CASE',
            'Invalid value. Supported values: 1,2.',
        ];

        yield [
            TestBackedIntEnum::class,
            0,
            'Invalid value. Supported values: 1,2.',
        ];
    }

    /**
     * @return iterable<array{0: string, 1: int|string}>
     */
    public static function getValidEnumData(): iterable
    {
        yield [
            TestUnitEnum::class,
            'CASE_1',
        ];

        yield [
            TestUnitEnum::class,
            'CASE_2',
        ];

        yield [
            TestBackedStringEnum::class,
            'CASE_1',
        ];

        yield [
            TestBackedStringEnum::class,
            'CS',
        ];

        yield [
            TestBackedIntEnum::class,
            1,
        ];

        yield [
            TestBackedIntEnum::class,
            2,
        ];
    }

    private function createValidatorFactory(): ContainsValidEnumValueValidator
    {
        return new ContainsValidEnumValueValidator();
    }
}
