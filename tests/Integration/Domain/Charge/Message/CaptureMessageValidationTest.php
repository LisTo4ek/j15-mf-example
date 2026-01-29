<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Charge\Message;

use App\Domain\Charge\Message\CaptureMessage;
use App\Domain\Validation\ContainsValidAmountToBeCaptured;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use Mockery\Mock;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CaptureMessageValidationTest extends KernelTestCase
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
    #[DataProvider('notValidMessageDataProvider')]
    public function validateWhenMessageNotValidWillThrowValidationException(
        CaptureMessage $message,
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
    #[DataProvider('validMessageDataProvider')]
    public function validateWhenMessageValidWillCountException0(
        CaptureMessage $message,
    ): void {
        /** @var ConstraintViolationList $errors */
        $errors = $this->validator->validate($message);

        self::assertEquals(0, $errors->count());
    }

    /**
     * @return iterable<string, array{CaptureMessage, string, array<string>}>
     */
    public static function notValidMessageDataProvider(): iterable
    {
        /** @var CheckoutPayment|Mock $payment */
        $payment = \Mockery::spy(CheckoutPayment::class);

        foreach (CheckoutChargeStatus::cases() as $status) {
            if (!\in_array($status, self::getValidCheckoutChargeStatus(), true)) {
                $charge = new CheckoutCharge(
                    $payment,
                    100.0,
                    Provider::MANUAL
                );
                $charge->setStatus($status);

                yield "with status $status->value" => [
                    CaptureMessage::create($charge),
                    ContainsValidStatus::WRONG_STATUS_ERROR,
                    ['charge'],
                ];
            }
        }

        foreach ([0.0, -100] as $amount) {
            $charge = new CheckoutCharge(
                $payment,
                100.0,
                Provider::MANUAL
            );
            $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

            yield "with wrong amount $amount" => [
                CaptureMessage::create($charge, $amount),
                GreaterThan::TOO_LOW_ERROR,
                ['amount'],
            ];
        }

        $charge = new CheckoutCharge(
            $payment,
            100.0,
            Provider::MANUAL
        );
        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

        yield 'with greater amount than authorized' => [
            CaptureMessage::create($charge, $charge->getAmount() + 1.0),
            ContainsValidAmountToBeCaptured::WRONG_AMOUNT_TO_BE_CAPTURED_ERROR,
            ['amount'],
        ];
    }

    /**
     * @return iterable<string, array{CaptureMessage}>
     */
    public static function validMessageDataProvider(): iterable
    {
        /** @var CheckoutPayment|Mock $payment */
        $payment = \Mockery::spy(CheckoutPayment::class);

        $checkoutCharge = new CheckoutCharge(
            $payment,
            100.0,
            Provider::MANUAL
        );

        foreach (self::getValidCheckoutChargeStatus() as $status) {
            yield "with status $status->value" => [
                (function (CheckoutCharge $charge, CheckoutChargeStatus $status): CaptureMessage {
                    $charge->setStatus($status);

                    return CaptureMessage::create($charge);
                })(
                    $checkoutCharge,
                    $status
                ),
            ];

            yield "with status $status->value and amount" => [
                (function (CheckoutCharge $charge, CheckoutChargeStatus $status): CaptureMessage {
                    $charge->setStatus($status);

                    return CaptureMessage::create($charge, 100.0);
                })(
                    $checkoutCharge,
                    $status
                ),
            ];
        }
    }

    /**
     * @return array<CheckoutChargeStatus>
     */
    private static function getValidCheckoutChargeStatus(): array
    {
        return [CheckoutChargeStatus::AUTHORIZED];
    }
}
