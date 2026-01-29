<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Domain\Validation\ContainsNotEmptyItems;
use App\Domain\Validation\ContainsNotEmptyItemsValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\Enum\CheckoutItemType;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsNotEmptyItemsValidatorTest extends TestCase
{
    /**
     * @throws \Throwable
     */
    #[Test]
    public function testValidateWhenConstrainNotInstanceOfContainsNotEmptyItemsWillThrowException(): void
    {
        $value = [];
        $constrain = self::createMock(Constraint::class);

        $validator = $this->createValidator();

        $this->expectException(UnexpectedTypeException::class);

        $validator->validate($value, $constrain);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    #[DataProvider('notAddViolationDataProvider')]
    public function testValidateWillNotAddViolation(
        callable $providedValue,
    ): void {
        [$value, $constraint, $executionContext] = $providedValue($this);

        $executionContext->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidator();
        $validator->initialize($executionContext);

        $validator->validate($value, $constraint);
    }

    /**
     * @throws \Throwable
     */
    #[Test]
    #[DataProvider('addViolationDataProvider')]
    public function testValidateWillAddViolation(
        callable $providedValue,
    ): void {
        [$value, $constraint, $executionContext] = $providedValue($this);

        $violation = $this->createMock(ConstraintViolationBuilderInterface::class);
        $violation->expects(self::once())
            ->method('setCode')
            ->with(ContainsNotEmptyItems::EMPTY_ITEMS_ERROR)
            ->willReturnSelf();
        $violation->expects(self::once())
            ->method('addViolation')
            ->willReturnSelf();

        $executionContext->expects(self::once())
            ->method('buildViolation')
            ->willReturn($violation);

        $validator = $this->createValidator();
        $validator->initialize($executionContext);

        $validator->validate($value, $constraint);
    }

    /**
     * @return iterable<string, array<callable>>
     */
    public static function notAddViolationDataProvider(): iterable
    {
        yield 'value not empty' => [
            static function (self $testCase): array {
                $value = [new CheckoutItemDto(1.0, false, CheckoutItemType::FLIGHT, 'test')];

                $constraint = $testCase->createMock(ContainsNotEmptyItems::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                return [$value, $constraint, $executionContext];
            },
        ];

        yield 'value is null' => [
            static function (self $testCase): array {
                $value = null;

                $constraint = $testCase->createMock(ContainsNotEmptyItems::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                $checkout = $testCase->createMock(Checkout::class);
                $checkout->method('getItems')
                    ->willReturn(new ArrayCollection([$testCase->createMock(CheckoutItem::class)]));

                $message = CheckoutUpdateMessage::create($checkout);

                $executionContext->method('getRoot')
                    ->willReturn($message);

                return [$value, $constraint, $executionContext];
            },
        ];

        yield 'root object not contains checkout' => [
            static function (self $testCase): array {
                $value = [];

                $constraint = $testCase->createMock(ContainsNotEmptyItems::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                $object = new \stdClass();
                $object->checkout = null;

                $executionContext->method('getRoot')
                    ->willReturn($object);

                return [$value, $constraint, $executionContext];
            },
        ];

        yield 'checkout items is empty' => [
            static function (self $testCase): array {
                $value = [];

                $constraint = $testCase->createMock(ContainsNotEmptyItems::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                $checkout = $testCase->createMock(Checkout::class);
                $checkout->method('getItems')
                    ->willReturn(new ArrayCollection());

                $message = CheckoutUpdateMessage::create($checkout);

                $executionContext->method('getRoot')
                    ->willReturn($message);

                return [$value, $constraint, $executionContext];
            },
        ];
    }

    /**
     * @return iterable<string, array<callable>>
     */
    public static function addViolationDataProvider(): iterable
    {
        yield 'checkout items is not empty and value is empty array' => [
            static function (self $testCase): array {
                $value = [];

                $constraint = $testCase->createMock(ContainsNotEmptyItems::class);
                $executionContext = $testCase->createMock(ExecutionContextInterface::class);

                $checkout = $testCase->createMock(Checkout::class);
                $checkout->method('getItems')
                    ->willReturn(new ArrayCollection([$testCase->createMock(CheckoutItem::class)]));

                $message = CheckoutUpdateMessage::create($checkout);

                $executionContext->method('getRoot')
                    ->willReturn($message);

                return [$value, $constraint, $executionContext];
            },
        ];
    }

    private function createValidator(): ContainsNotEmptyItemsValidator
    {
        return new ContainsNotEmptyItemsValidator();
    }
}
