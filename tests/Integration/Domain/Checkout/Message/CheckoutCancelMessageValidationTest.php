<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Checkout\Message;

use App\Domain\Checkout\Message\CheckoutCancelMessage;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CheckoutCancelMessageValidationTest extends KernelTestCase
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
    #[DataProvider('notValidCheckoutCancelMessageDataProvider')]
    public function validateWhenCheckoutCancelMessageNotValidWillThrowValidationException(
        CheckoutCancelMessage $message,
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
    #[DataProvider('validCheckoutCancelMessageDataProvider')]
    public function validateWhenCheckoutCancelMessageValidWillCountException0(
        CheckoutCancelMessage $message,
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($message);

        self::assertEquals(0, $errors->count());
    }

    /**
     * @return iterable<string, array{CheckoutCancelMessage, string, array<string>}>
     */
    public static function notValidCheckoutCancelMessageDataProvider(): iterable
    {
        $checkout = new Checkout(null, '', '', '', 200.0, Currency::EUR);
        foreach (CheckoutStatus::cases() as $status) {
            if (!\in_array($status, self::getValidCheckoutStatus(), true)) {
                yield "with status $status->value" => [
                    (static function (Checkout $checkout, CheckoutStatus $status): CheckoutCancelMessage {
                        $checkout->setStatus($status);

                        return CheckoutCancelMessage::create($checkout);
                    })(
                        $checkout,
                        $status
                    ),
                    ContainsValidStatus::WRONG_STATUS_ERROR,
                    ['checkout'],
                ];
            }
        }
    }

    /**
     * @return iterable<string, array{CheckoutCancelMessage}>
     */
    public static function validCheckoutCancelMessageDataProvider(): iterable
    {
        $checkout = new Checkout(null, '', '', '', 200.0, Currency::EUR);
        foreach (self::getValidCheckoutStatus() as $status) {
            yield "with status $status->value" => [
                (function (Checkout $checkout, CheckoutStatus $status): CheckoutCancelMessage {
                    $checkout->setStatus($status);

                    return CheckoutCancelMessage::create($checkout);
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
        return [CheckoutStatus::CREATED, CheckoutStatus::INITIALIZED];
    }
}
