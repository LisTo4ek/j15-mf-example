<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Checkout\Message;

use App\Domain\Checkout\Message\CheckoutChargeMessage;
use App\Domain\Validation\ContainsNotEmptyCheckoutItems;
use App\Domain\Validation\ContainsNotEmptyCheckoutPayments;
use App\Domain\Validation\ContainsValidBillingAddress;
use App\Domain\Validation\ContainsValidBillingContact;
use App\Domain\Validation\ContainsValidCheckoutPaymentsAmount;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CheckoutChargeMessageValidationTest extends KernelTestCase
{
    private ?ValidatorInterface $validator = null;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        self::bootKernel();

        $container = self::getContainer();

        $this->validator = $container->get(ValidatorInterface::class);
    }

    protected function tearDown(): void
    {
        $this->validator = null;

        parent::tearDown();
    }

    /**
     * @param array<string> $expectedFields
     */
    #[Test]
    #[DataProvider('notValidCheckoutChargeMessageDataProvider')]
    public function validateWhenCheckoutChargeMessageNotValidWillThrowValidationException(
        CheckoutChargeMessage $message,
        string $expectedErrorCode,
        array $expectedFields
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($message);

        /** @var array<ConstraintViolation> $errorList */
        $errorList = \iterator_to_array($errors->findByCodes($expectedErrorCode));

        $errorFields = \array_map(static function (ConstraintViolation $error): string {
            return $error->getPropertyPath();
        }, $errorList);

        foreach ($expectedFields as $field) {
            self::assertContains($field, $errorFields);
        }

        self::assertSameSize($expectedFields, $errorFields);
    }

    #[Test]
    #[DataProvider('validCheckoutChargeMessageDataProvider')]
    public function validateWhenCheckoutChargeMessageValidWillCountException0(
        CheckoutChargeMessage $message
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($message);

        self::assertEquals(0, $errors->count());
    }

    /**
     * @return iterable<string, array{CheckoutChargeMessage, string, array<string>}>
     */
    public static function notValidCheckoutChargeMessageDataProvider(): iterable
    {
        $checkout = self::createCheckout();
        foreach (CheckoutStatus::cases() as $status) {
            if (!\in_array($status, self::getValidCheckoutStatus(), true)) {
                yield "with status $status->value" => [
                    (static function (Checkout $checkout, CheckoutStatus $status): CheckoutChargeMessage {
                        $checkout->setStatus($status);

                        return CheckoutChargeMessage::create($checkout, true, null);
                    })(
                        $checkout,
                        $status
                    ),
                    ContainsValidStatus::WRONG_STATUS_ERROR,
                    ['checkout'],
                ];
            }
        }

        $checkout = self::createCheckout(false);
        yield 'with empty payments' => [
            (static function (Checkout $checkout): CheckoutChargeMessage {
                return CheckoutChargeMessage::create($checkout, true, null);
            })(
                $checkout
            ),
            ContainsNotEmptyCheckoutPayments::EMPTY_PAYMENTS_ERROR,
            ['checkout'],
        ];

        $checkout = self::createCheckout();
        yield 'with empty items' => [
            (static function (Checkout $checkout): CheckoutChargeMessage {
                return CheckoutChargeMessage::create($checkout, true, null);
            })(
                $checkout
            ),
            ContainsNotEmptyCheckoutItems::EMPTY_ITEMS_ERROR,
            ['checkout'],
        ];

        $checkout = self::createCheckout(false);
        yield 'with wrong payment amounts' => [
            (static function (Checkout $checkout): CheckoutChargeMessage {
                $checkout->addPayment(
                    new CheckoutPayment($checkout, PaymentOption::AFFIRM, $checkout->getAmount() - 10.0)
                );
                $checkout->addItem(
                    new CheckoutItem($checkout, CheckoutItemType::FLEXIBLE_TICKET, $checkout->getAmount() - 20.0, '')
                );

                return CheckoutChargeMessage::create($checkout, true, null);
            })(
                $checkout
            ),
            ContainsValidCheckoutPaymentsAmount::WRONG_PAYMENTS_AMOUNT_ERROR,
            ['checkout'],
        ];

        $checkout = self::createCheckout();
        yield 'with wrong billing address' => [
            (static function (Checkout $checkout): CheckoutChargeMessage {
                return CheckoutChargeMessage::create($checkout, true, null);
            })(
                $checkout
            ),
            ContainsValidBillingAddress::NOT_VALID_BILLING_ADDRESS_ERROR,
            ['checkout'],
        ];

        $checkout = self::createCheckout();
        yield 'with wrong billing contact' => [
            (static function (Checkout $checkout): CheckoutChargeMessage {
                return CheckoutChargeMessage::create($checkout, true, null);
            })(
                $checkout
            ),
            ContainsValidBillingContact::NOT_VALID_BILLING_CONTACT_ERROR,
            ['checkout'],
        ];
    }

    /**
     * @return iterable<string, array{CheckoutChargeMessage}>
     */
    public static function validCheckoutChargeMessageDataProvider(): iterable
    {
        $checkout = self::createCheckout(false);
        foreach (self::getValidCheckoutStatus() as $status) {
            yield "with status $status->value" => [
                (function (Checkout $checkout, CheckoutStatus $status): CheckoutChargeMessage {
                    $checkout->setStatus($status);
                    $checkout->addPayment(
                        new CheckoutPayment($checkout, PaymentOption::CARD, $checkout->getAmount())
                    );
                    $checkout->addItem(
                        new CheckoutItem($checkout, CheckoutItemType::FLIGHT, $checkout->getAmount(), '')
                    );
                    $address = $checkout->getAddress();
                    $address->setZip('some_test_zip');
                    $address->setCountry('some_test_value');
                    $address->setCity('some_test_city');
                    $address->setLine1('some_test_line1');

                    $contact = $checkout->getContact();
                    $contact->setName('some_name');
                    $contact->setEmail('some_email');
                    $contact->setPhone('some_phone');

                    return CheckoutChargeMessage::create($checkout, true, null);
                })(
                    $checkout,
                    $status
                ),
            ];
        }

        $checkout = self::createCheckout(false);
        foreach (self::getValidCheckoutStatus() as $status) {
            yield "without billing address and contact and status $status->value" => [
                (function (Checkout $checkout, CheckoutStatus $status): CheckoutChargeMessage {
                    $checkout->setStatus($status);
                    $checkout->addPayment(
                        new CheckoutPayment($checkout, PaymentOption::AFFIRM, $checkout->getAmount())
                    );
                    $checkout->addItem(
                        new CheckoutItem($checkout, CheckoutItemType::FLIGHT, $checkout->getAmount(), '')
                    );

                    return CheckoutChargeMessage::create($checkout, true, null);
                })(
                    $checkout,
                    $status
                ),
            ];
        }
    }

    /**
     * @return array<CheckoutStatus>
     */
    private static function getValidCheckoutStatus(): array
    {
        return [CheckoutStatus::CREATED];
    }

    private static function createCheckout(bool $withPayment = true): Checkout
    {
        $checkout = new Checkout(null, '', '', '', 200.0, Currency::EUR);

        if ($withPayment) {
            $checkout->addPayment(new CheckoutPayment($checkout, PaymentOption::CARD, 200.0));
        }

        return $checkout;
    }
}
