<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\CardValidation;

use App\Domain\Charge\Service\CardValidation\CardValidationFinalizeService;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardValidationStatus;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CardValidationFinalizeServiceTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notValidTypeDataProvider')]
    public function testFinalizeWhenChargeTypeNotCardValidationWillDoNothing(
        CheckoutChargeType $type
    ): void {
        $charge = self::createMock(CheckoutCharge::class);

        $payment = self::createMock(CheckoutPayment::class);

        $charge->expects(self::once())
            ->method('getCheckoutPayment')
            ->willReturn($payment);

        $charge->expects(self::never())
            ->method('getType')
            ->willReturn($type);

        $payment->expects(self::never())
            ->method('setCardValidation');

        $service = $this->createService();

        $service->finalize($charge);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testFinalizeWillSetNewCardValidationStatus(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $charge->expects(self::once())
            ->method('getStatus')
            ->willReturn(CheckoutChargeStatus::AUTHORIZED);

        $payment = self::createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getCardValidation')
            ->willReturn(CardValidationStatus::PENDING);

        $charge->expects(self::once())
            ->method('getCheckoutPayment')
            ->willReturn($payment);

        $charge->expects(self::once())
            ->method('getType')
            ->willReturn(CheckoutChargeType::CARD_VALIDATION);

        $payment->expects(self::once())
            ->method('setCardValidation')
            ->with(self::isInstanceOf(CardValidationStatus::class));

        $service = $this->createService();

        $service->finalize($charge);
    }

    /**
     * @return iterable<string, array{CheckoutChargeType}>
     */
    public static function notValidTypeDataProvider(): iterable
    {
        foreach (CheckoutChargeType::cases() as $type) {
            if (!$type->isCardValidation()) {
                yield "with type $type->value" => [
                    $type,
                ];
            }
        }
    }

    private function createService(): CardValidationFinalizeService
    {
        return new CardValidationFinalizeService();
    }
}
