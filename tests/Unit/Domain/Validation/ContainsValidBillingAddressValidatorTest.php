<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsValidBillingAddress;
use App\Domain\Validation\ContainsValidBillingAddressValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutAddress;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\PaymentOption;
use Doctrine\Common\Collections\ArrayCollection;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidBillingAddressValidatorTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notValidAddressGeneratorDataProvider')]
    public function testValidateWhenAddressIsNotValidWillAddViolation(
        callable $addressGenerator,
    ): void {
        $value = self::createCheckout();

        $address = $addressGenerator($value);
        $value->shouldReceive('getAddress')
            ->andReturn($address);

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var ContainsValidBillingAddress $constrain */
        $constrain = $this->getMockBuilder(ContainsValidBillingAddress::class)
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
    #[DataProvider('validAddressGeneratorDataProvider')]
    public function testValidateWhenAddressIsValidWillNotAddViolation(
        Checkout $value,
    ): void {
        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var ContainsValidBillingAddress $constrain */
        $constrain = $this->getMockBuilder(ContainsValidBillingAddress::class)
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
    public static function notValidAddressGeneratorDataProvider(): iterable
    {
        yield 'without zip' => [
            static function (Checkout $checkout): CheckoutAddress {
                $address = new CheckoutAddress($checkout);
                $address->setCountry('some_test_value');
                $address->setCity('some_test_city');
                $address->setLine1('some_test_line1');

                return $address;
            },
        ];

        yield 'without country' => [
            static function (Checkout $checkout): CheckoutAddress {
                $address = new CheckoutAddress($checkout);
                $address->setZip('some_test_zip');
                $address->setCity('some_test_city');
                $address->setLine1('some_test_line1');

                return $address;
            },
        ];

        yield 'without city' => [
            static function (Checkout $checkout): CheckoutAddress {
                $address = new CheckoutAddress($checkout);
                $address->setZip('some_test_zip');
                $address->setCountry('some_test_value');
                $address->setLine1('some_test_line1');

                return $address;
            },
        ];

        yield 'without line1' => [
            static function (Checkout $checkout): CheckoutAddress {
                $address = new CheckoutAddress($checkout);
                $address->setZip('some_test_zip');
                $address->setCountry('some_test_value');
                $address->setCity('some_test_city');

                return $address;
            },
        ];
    }

    /**
     * @return iterable<string, array<Checkout>>
     */
    public static function validAddressGeneratorDataProvider(): iterable
    {
        $checkout = self::createCheckout();

        yield 'with valid billing address and payments by card' => [
            (static function (Checkout|MockInterface $checkout): Checkout {
                $address = new CheckoutAddress($checkout);
                $address->setZip('some_test_zip');
                $address->setCountry('some_test_value');
                $address->setCity('some_test_city');
                $address->setLine1('some_test_line1');

                $checkout->shouldReceive('getAddress')
                    ->andReturn($address);

                return $checkout;
            })(
                $checkout
            ),
        ];

        $checkout = self::createCheckout(false);

        yield 'with empty billing address and without payments by card' => [
            (static function (Checkout|MockInterface $checkout): Checkout|MockInterface {
                $address = new CheckoutAddress($checkout);

                $checkout->shouldReceive('getAddress')
                    ->andReturn($address);

                return $checkout;
            })(
                $checkout
            ),
        ];
    }

    private function createValidatorFactory(): ContainsValidBillingAddressValidator
    {
        return new ContainsValidBillingAddressValidator();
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
