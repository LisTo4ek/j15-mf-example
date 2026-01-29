<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsValidBillingContact;
use App\Domain\Validation\ContainsValidBillingContactValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutContact;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use Doctrine\Common\Collections\ArrayCollection;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidBillingContactValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notValidContactGeneratorDataProvider')]
    public function testValidateWhenContactIsNotValidWillAddViolation(
        callable $contactGenerator
    ): void {
        $value = self::createCheckout();

        $contact = $contactGenerator($value);
        $value->shouldReceive('getContact')
            ->andReturn($contact);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var MockObject|ContainsValidBillingContact $constrain */
        $constrain = $this->getMockBuilder(ContainsValidBillingContact::class)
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
    #[DataProvider('validContactGeneratorDataProvider')]
    public function testValidateWhenContactIsValidWillNotAddViolation(
        Checkout $value
    ): void {
        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidBillingContact $constrain */
        $constrain = $this->getMockBuilder(ContainsValidBillingContact::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($value, $constrain);
    }

    /**
     * @return iterable<string, array<callable>>
     */
    public static function notValidContactGeneratorDataProvider(): iterable
    {
        yield 'without name' => [
            static function (Checkout $checkout): CheckoutContact {
                $contact = new CheckoutContact($checkout);
                $contact->setEmail('some_test_email');
                $contact->setPhone('some_test_phone');

                return $contact;
            },
        ];

        yield 'without email' => [
            static function (Checkout $checkout): CheckoutContact {
                $contact = new CheckoutContact($checkout);
                $contact->setName('some_test_name');
                $contact->setPhone('some_test_phone');

                return $contact;
            },
        ];

        yield 'without phone' => [
            static function (Checkout $checkout): CheckoutContact {
                $contact = new CheckoutContact($checkout);
                $contact->setName('some_test_name');
                $contact->setEmail('some_test_email');

                return $contact;
            },
        ];
    }

    /**
     * @return iterable<string, array<Checkout>>
     */
    public static function validContactGeneratorDataProvider(): iterable
    {
        $checkout = self::createCheckout();

        yield 'with valid billing contact and payments by card' => [
            (static function (Checkout|MockInterface $checkout): Checkout {
                $contact = new CheckoutContact($checkout);
                $contact->setName('some_name');
                $contact->setEmail('some_email');
                $contact->setPhone('some_phone');

                $checkout->shouldReceive('getContact')
                    ->andReturn($contact);

                return $checkout;
            })(
                $checkout
            ),
        ];

        $checkout = self::createCheckout(false);

        yield 'with empty billing contact and without payments by card' => [
            (static function (Checkout|MockInterface $checkout): Checkout {
                $contact = new CheckoutContact($checkout);

                $checkout->shouldReceive('getContact')
                    ->andReturn($contact);

                return $checkout;
            })(
                $checkout
            ),
        ];
    }

    private function createValidatorFactory(): ContainsValidBillingContactValidator
    {
        return new ContainsValidBillingContactValidator();
    }

    private static function createCheckout(bool $withPayment = true): Checkout|MockInterface
    {
        /** @var Checkout|MockInterface $checkoutMock */
        $checkoutMock = \Mockery::spy(Checkout::class);

        if ($withPayment) {
            $payments = new ArrayCollection([new CheckoutPayment($checkoutMock, PaymentOption::CARD, 10.0)]);
        } else {
            $payments = new ArrayCollection();
        }

        $checkoutMock->shouldReceive('getPayments')->andReturn($payments);

        return $checkoutMock;
    }
}
