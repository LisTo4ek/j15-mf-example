<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Checkout\Message;

use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Domain\Validation\ContainsNotEmptyItems;
use App\Domain\Validation\ContainsValidPaymentOptions;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\Checkout;
use App\Entity\CheckoutItem;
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

final class CheckoutUpdateMessageValidationTest extends KernelTestCase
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
    #[DataProvider('notValidCheckoutUpdateMessageDataProvider')]
    public function testValidateWhenCheckoutUpdateMessageNotValidWillThrowValidationException(
        CheckoutUpdateMessage $message,
        string $expectedErrorCode,
        array $expectedFields,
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
    #[DataProvider('validCheckoutUpdateMessageDataProvider')]
    public function testValidateWhenCheckoutUpdateMessageValidWillCountException0(
        CheckoutUpdateMessage $message,
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($message);

        self::assertEquals(0, $errors->count());
    }

    /**
     * @return iterable<string, array{CheckoutUpdateMessage, string, array<string>}>
     */
    public static function notValidCheckoutUpdateMessageDataProvider(): iterable
    {
        $checkout = new Checkout(null, '', '', '', 200.0, Currency::EUR);
        foreach (CheckoutStatus::cases() as $status) {
            if (!\in_array($status, self::getValidCheckoutStatus(), true)) {
                yield "with status $status->value" => [
                    (static function (Checkout $checkout, CheckoutStatus $status): CheckoutUpdateMessage {
                        $checkout->setStatus($status);

                        return CheckoutUpdateMessage::create($checkout);
                    })(
                        $checkout,
                        $status
                    ),
                    ContainsValidStatus::WRONG_STATUS_ERROR,
                    ['checkout'],
                ];
            }
        }

        yield 'with wrong payment options' => [
            (static function (Checkout $checkout): CheckoutUpdateMessage {
                $checkout->setPaymentOptions([PaymentOption::POINTS]);

                $checkoutPayment = CheckoutPaymentDto::create(PaymentOption::AFFIRM);

                return CheckoutUpdateMessage::create(
                    checkout: $checkout,
                    payments: [$checkoutPayment]
                );
            })(
                $checkout
            ),
            ContainsValidPaymentOptions::WRONG_PAYMENT_OPTIONS_ERROR,
            ['payments'],
        ];

        yield 'with not empty checkout items' => [
            (static function (Checkout $checkout): CheckoutUpdateMessage {
                $checkout->setPaymentOptions([PaymentOption::POINTS]);
                $checkout->addItem(new CheckoutItem($checkout, CheckoutItemType::AGENT_FEE, 1.0, 'test'));

                return CheckoutUpdateMessage::create(
                    checkout: $checkout,
                    items: []
                );
            })(
                $checkout
            ),
            ContainsNotEmptyItems::EMPTY_ITEMS_ERROR,
            ['items'],
        ];
    }

    /**
     * @return iterable<string, array{CheckoutUpdateMessage}>
     */
    public static function validCheckoutUpdateMessageDataProvider(): iterable
    {
        $checkout = new Checkout(null, '', '', '', 200.0, Currency::EUR);
        foreach (self::getValidCheckoutStatus() as $status) {
            yield "with status $status->value" => [
                (function (Checkout $checkout, CheckoutStatus $status): CheckoutUpdateMessage {
                    $checkout->setStatus($status);
                    $checkout->setPaymentOptions([PaymentOption::AFFIRM]);

                    $checkoutPayment = CheckoutPaymentDto::create(PaymentOption::AFFIRM);
                    $checkoutItem = new CheckoutItemDto(1.0, false, CheckoutItemType::FLIGHT, 'test');

                    return CheckoutUpdateMessage::create(
                        checkout: $checkout,
                        items: [$checkoutItem],
                        payments: [$checkoutPayment]
                    );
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
}
