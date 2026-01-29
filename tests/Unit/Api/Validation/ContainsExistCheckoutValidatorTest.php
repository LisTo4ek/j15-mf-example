<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api\Validation;

use App\Api\Validation\ContainsExistCheckout;
use App\Api\Validation\ContainsExistCheckoutValidator;
use App\Entity\Checkout;
use App\Repository\Checkout\CheckoutRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsExistCheckoutValidatorTest extends TestCase
{
    private CheckoutRepository|MockObject|null $repository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = self::createMock(CheckoutRepository::class);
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
    public function testValidateWhenCheckoutWithValueIdNotExistWillAddViolation(): void
    {
        $value = Uuid::v4()->toRfc4122();

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsExistCheckout $constrain */
        $constrain = $this->getMockBuilder(ContainsExistCheckout::class)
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
    public function testValidateWhenCheckoutWithValueIdExistWillNotAddViolation(): void
    {
        $value = Uuid::v4()->toRfc4122();

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsExistCheckout $constrain */
        $constrain = $this->getMockBuilder(ContainsExistCheckout::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $this->repository->expects(self::once())
            ->method('find')
            ->with($value)
            ->willReturn(self::createMock(Checkout::class));

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsExistCheckoutValidator
    {
        return new ContainsExistCheckoutValidator(
            $this->repository
        );
    }
}
