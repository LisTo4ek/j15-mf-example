<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use App\Domain\Validation\ContainsValidCheckoutPaymentsAmount;
use App\Domain\Validation\ContainsValidCheckoutPaymentsAmountValidator;
use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

final class ContainsValidCheckoutPaymentsAmountValidatorTest extends TestCase
{
    private const string REF_ID = 'some_id';
    private const string LOCALE = 'some_locale';
    private const string IP = 'some_ip';
    private const string USER_AGENT = 'some_ip';
    private const float AMOUNT = 2000.0;
    private const Currency CURRENCY = Currency::GBP;

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notValidPaymentsAmountGeneratorDataProvider')]
    public function testValidateWhenPaymentsAmountIsNotValidWillAddViolation(
        Checkout $value
    ): void {
        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder
            ->method('setCode')
            ->with(self::isType('string'))
            ->willReturn($constraintViolationBuilder);

        $constraintViolationBuilder->expects(self::once())
            ->method('addViolation');

        /** @var MockObject|ContainsValidCheckoutPaymentsAmount $constrain */
        $constrain = $this->getMockBuilder(ContainsValidCheckoutPaymentsAmount::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = $this->createMock(ExecutionContextInterface::class);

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
    public function testValidateWhenPaymentsAmountIsValidWillNotAddViolation(): void
    {
        $checkout = self::createCheckout();
        $checkout->addPayment(new CheckoutPayment($checkout, PaymentOption::CARD, self::AMOUNT));
        $checkout->addItem(new CheckoutItem($checkout, CheckoutItemType::FLIGHT, self::AMOUNT, ''));

        $constraintViolationBuilder = self::createMock(ConstraintViolationBuilderInterface::class);

        $constraintViolationBuilder->expects(self::never())
            ->method('addViolation');

        /** @var MockObject|ContainsValidCheckoutPaymentsAmount $constrain */
        $constrain = $this->getMockBuilder(ContainsValidCheckoutPaymentsAmount::class)
            ->disableOriginalConstructor()
            ->getMock();

        $executionContextMock = self::createMock(ExecutionContextInterface::class);

        $executionContextMock->expects(self::never())
            ->method('buildViolation');

        $validator = $this->createValidatorFactory();

        $validator->initialize($executionContextMock);
        $validator->validate($checkout, $constrain);
    }

    /**
     * @return iterable<string, array<Checkout>>
     */
    public static function notValidPaymentsAmountGeneratorDataProvider(): iterable
    {
        yield 'not equals payments amount with items amount' => [
            (function (): Checkout {
                $checkout = self::createCheckout();

                $checkout->addPayment(new CheckoutPayment($checkout, PaymentOption::CARD, self::AMOUNT));
                $checkout->addItem(new CheckoutItem($checkout, CheckoutItemType::FLIGHT, self::AMOUNT - 10, ''));

                return $checkout;
            })(),
        ];

        yield 'not equals payments amount with checkout amount' => [
            (function (): Checkout {
                $checkout = self::createCheckout();

                $checkout->addPayment(new CheckoutPayment($checkout, PaymentOption::CARD, self::AMOUNT - 10));
                $checkout->addItem(new CheckoutItem($checkout, CheckoutItemType::FLIGHT, self::AMOUNT, ''));

                return $checkout;
            })(),
        ];

        yield 'not equals items amount with checkout amount' => [
            (function (): Checkout {
                $checkout = self::createCheckout();

                $checkout->addPayment(new CheckoutPayment($checkout, PaymentOption::CARD, self::AMOUNT - 10));
                $checkout->addItem(new CheckoutItem($checkout, CheckoutItemType::FLIGHT, self::AMOUNT - 10, ''));

                return $checkout;
            })(),
        ];
    }

    private function createValidatorFactory(): ContainsValidCheckoutPaymentsAmountValidator
    {
        return new ContainsValidCheckoutPaymentsAmountValidator();
    }

    private static function createCheckout(): Checkout
    {
        return new Checkout(self::REF_ID, self::LOCALE, self::IP, self::USER_AGENT, self::AMOUNT, self::CURRENCY);
    }
}
