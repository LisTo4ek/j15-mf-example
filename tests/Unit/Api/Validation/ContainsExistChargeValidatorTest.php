<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api\Validation;

use App\Api\Validation\ContainsExistCharge;
use App\Api\Validation\ContainsExistChargeValidator;
use App\Entity\CheckoutCharge;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsExistChargeValidatorTest extends TestCase
{
    private CheckoutChargeRepository|MockObject|null $repository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = self::createMock(CheckoutChargeRepository::class);
    }

    protected function tearDown(): void
    {
        $this->repository = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenChargeWithValueIdNotExistWillAddViolation(): void
    {
        $value = 9999;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsExistCharge $constrain */
        $constrain = $this->getMockBuilder(ContainsExistCharge::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $this->repository->expects(self::once())
            ->method('find')
            ->with($value)
            ->willReturn(null);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenChargeWithValueIdExistWillNotAddViolation(): void
    {
        $value = 9977;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsExistCharge $constrain */
        $constrain = $this->getMockBuilder(ContainsExistCharge::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $this->repository->expects(self::once())
            ->method('find')
            ->with($value)
            ->willReturn(self::createMock(CheckoutCharge::class));

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsExistChargeValidator
    {
        return new ContainsExistChargeValidator(
            $this->repository
        );
    }
}
