<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Checkout\Dto\PointsDetailsDto;
use App\Domain\Validation\ContainsValidPointsQuantity;
use App\Domain\Validation\ContainsValidPointsQuantityValidator;
use App\Entity\Points;
use App\Repository\Points\PointsRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidPointsQuantityValidatorTest extends TestCase
{
    private PointsRepository|MockObject|null $repository = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = self::createMock(PointsRepository::class);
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
    public function testValidateWhenValueIsEmptyWillNotAddViolation(): void
    {
        $value = null;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidPointsQuantity $constrain */
        $constrain = $this->getMockBuilder(ContainsValidPointsQuantity::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidator();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenPointsByPointsTypeNotFoundWillNotAddViolation(): void
    {
        $value = 1;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidPointsQuantity $constrain */
        $constrain = $this->getMockBuilder(ContainsValidPointsQuantity::class)
            ->disableOriginalConstructor()
            ->getMock();

        $type = 'amex';

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getObject')
            ->willReturn(new PointsDetailsDto($value, $type));

        $this->repository->expects(self::once())
            ->method('findActive')
            ->with($type)
            ->willReturn(null);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidator();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenRepositoryThrowExceptionWillNotAddViolation(): void
    {
        $value = 1;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidPointsQuantity $constrain */
        $constrain = $this->getMockBuilder(ContainsValidPointsQuantity::class)
            ->disableOriginalConstructor()
            ->getMock();

        $type = 'amex';

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getObject')
            ->willReturn(new PointsDetailsDto($value, $type));

        $this->repository->expects(self::once())
            ->method('findActive')
            ->with($type)
            ->willThrowException(new \Exception());

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidator();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenQuantityMoreThenPointsMinQuantityAndLessThanMaxWillNotAddViolation(): void
    {
        $value = 100;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidPointsQuantity $constrain */
        $constrain = $this->getMockBuilder(ContainsValidPointsQuantity::class)
            ->disableOriginalConstructor()
            ->getMock();

        $type = 'amex';

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getObject')
            ->willReturn(new PointsDetailsDto($value, $type));

        $points = self::createMock(Points::class);
        $points->expects(self::once())
            ->method('getMinAmount')
            ->willReturn($value - 1);

        $points->expects(self::once())
            ->method('getMaxAmount')
            ->willReturn($value + 1);

        $this->repository->expects(self::once())
            ->method('findActive')
            ->with($type)
            ->willReturn($points);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidator();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenQuantityLessThenPointsMinQuantityWillAddViolation(): void
    {
        $value = 100;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::once())
            ->method('setCode')
            ->with(ContainsValidPointsQuantity::NOT_VALID_MIN_VALUE_QUANTITY_ERROR)
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var MockObject|ContainsValidPointsQuantity $constrain */
        $constrain = $this->getMockBuilder(ContainsValidPointsQuantity::class)
            ->disableOriginalConstructor()
            ->getMock();

        $type = 'amex';

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getObject')
            ->willReturn(new PointsDetailsDto($value, $type));

        $points = self::createMock(Points::class);
        $points->expects(self::atLeastOnce())
            ->method('getMinAmount')
            ->willReturn($value + 1);

        $points->expects(self::once())
            ->method('getMaxAmount')
            ->willReturn($value + 1);

        $this->repository->expects(self::once())
            ->method('findActive')
            ->with($type)
            ->willReturn($points);

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->willReturn($constraintViolationBuilder);

        $validator = $this->createValidator();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testValidateWhenQuantityMoreThenPointsMaxQuantityWillAddViolation(): void
    {
        $value = 100;

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::once())
            ->method('setCode')
            ->with(ContainsValidPointsQuantity::NOT_VALID_MAX_VALUE_QUANTITY_ERROR)
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsValidPointsQuantity $constrain */
        $constrain = $this->getMockBuilder(ContainsValidPointsQuantity::class)
            ->disableOriginalConstructor()
            ->getMock();

        $type = 'amex';

        $executionContextMock = self::createMock(ExecutionContextInterface::class);
        $executionContextMock->expects(self::once())
            ->method('getObject')
            ->willReturn(new PointsDetailsDto($value, $type));

        $points = self::createMock(Points::class);
        $points->expects(self::once())
            ->method('getMinAmount')
            ->willReturn($value - 1);

        $points->expects(self::atLeastOnce())
            ->method('getMaxAmount')
            ->willReturn($value - 1);

        $this->repository->expects(self::once())
            ->method('findActive')
            ->with($type)
            ->willReturn($points);

        $executionContextMock->expects(self::once())
            ->method('buildViolation')
            ->willReturn($constraintViolationBuilder);

        $validator = $this->createValidator();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    private function createValidator(): ContainsValidPointsQuantityValidator
    {
        return new ContainsValidPointsQuantityValidator(
            $this->repository
        );
    }
}
