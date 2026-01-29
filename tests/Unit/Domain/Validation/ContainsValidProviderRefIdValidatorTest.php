<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsValidProviderRefId;
use App\Domain\Validation\ContainsValidProviderRefIdValidator;
use App\Entity\CheckoutCharge;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidProviderRefIdValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notValidProviderRefIdDataProvider')]
    public function testValidateWhenProviderRefIdIsEmptyWillAddViolation(
        ?string $providerRefId
    ): void {
        $value = self::createMock(CheckoutCharge::class);
        $value->method('getProviderRefId')
            ->willReturn($providerRefId);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var MockObject|ContainsValidProviderRefId $constrain */
        $constrain = $this->getMockBuilder(ContainsValidProviderRefId::class)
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
        $value = self::createMock(CheckoutCharge::class);
        $value->method('getProviderRefId')
            ->willReturn('some_not_empty_value');

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidProviderRefId $constrain */
        $constrain = $this->getMockBuilder(ContainsValidProviderRefId::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @return iterable<string, array{string|null}>
     */
    public static function notValidProviderRefIdDataProvider(): iterable
    {
        yield 'with null value' => [
            null,
        ];

        yield 'with empty value' => [
            '',
        ];
    }

    private function createValidatorFactory(): ContainsValidProviderRefIdValidator
    {
        return new ContainsValidProviderRefIdValidator();
    }
}
