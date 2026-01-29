<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api\Validation;

use App\Api\Validation\ContainsExistPayment;
use App\Api\Validation\ContainsExistPaymentValidator;
use App\Entity\CheckoutPayment;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsExistPaymentValidatorTest extends TestCase
{
    private EntityManagerInterface|MockObject|null $em = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->em = self::createMock(EntityManagerInterface::class);
    }

    protected function tearDown(): void
    {
        $this->em = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     * @throws ORMException
     * @throws OptimisticLockException
     */
    #[Test]
    public function testValidateWhenCheckoutPaymentWithValueNotExistWillAddViolation(): void
    {
        $value = 10;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsExistPayment $constrain */
        $constrain = $this->getMockBuilder(ContainsExistPayment::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $this->em->expects(self::once())
            ->method('find')
            ->with(CheckoutPayment::class, $value)
            ->willReturn(null);

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     * @throws ORMException
     * @throws OptimisticLockException
     */
    #[Test]
    public function testValidateWhenCheckoutPaymentWithValueIdExistWillNotAddViolation(): void
    {
        $value = 12;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsExistPayment $constrain */
        $constrain = $this->getMockBuilder(ContainsExistPayment::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $this->em->expects(self::once())
            ->method('find')
            ->with(CheckoutPayment::class, $value)
            ->willReturn($this->createMock(CheckoutPayment::class));

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidatorFactory(): ContainsExistPaymentValidator
    {
        return new ContainsExistPaymentValidator(
            $this->em
        );
    }
}
