<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service;

use App\Domain\Charge\Service\ProviderRule\ProviderRuleServiceInterface;
use App\Domain\Checkout\Service\CardValidation\CardValidationInitService;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardValidationStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\ProviderRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CardValidationInitServiceTest extends TestCase
{
    private ProviderRuleServiceInterface|MockObject|null $providerRuleService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->providerRuleService = self::createMock(ProviderRuleServiceInterface::class);
    }

    protected function tearDown(): void
    {
        $this->providerRuleService = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInitWhenCardValidationHasGeneralRuleWillDoNothing(): void
    {
        $payment = self::createMock(CheckoutPayment::class);
        $payment->method('getPaymentOption')
            ->willReturn(PaymentOption::CARD);

        $payment->expects(self::never())
            ->method('setCardValidation')
            ->with(CardValidationStatus::PENDING);

        $this->providerRuleService->expects(self::atLeast(1))
            ->method('bestRule')
            ->willReturnCallback(function ($p1, $t1, $pr1) use ($payment): ProviderRule|MockObject|null {
                self::assertEquals($payment, $p1);
                self::assertNull($pr1);

                return match ($t1) {
                    CheckoutChargeType::PAYMENT => $this->createMock(ProviderRule::class),
                    default => null,
                };
            });

        $service = $this->createService();

        $service->init($payment);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInitWhenCardValidationDontHaveValidationRuleWillDoNothing(): void
    {
        $payment = self::createMock(CheckoutPayment::class);
        $payment->method('getPaymentOption')
            ->willReturn(PaymentOption::CARD);

        $payment->expects(self::never())
            ->method('setCardValidation')
            ->with(CardValidationStatus::PENDING);

        $this->providerRuleService->expects(self::atLeast(1))
            ->method('bestRule')
            ->willReturnCallback(function ($p1, $t1, $pr1) use ($payment): ProviderRule|MockObject|null {
                self::assertEquals($payment, $p1);
                self::assertNull($pr1);

                return null;
            });

        $service = $this->createService();

        $service->init($payment);
    }

    /**
     * @throws Exception
     */

    #[Test]
    #[DataProvider('notValidPaymentOptions')]
    public function testInitWhenPaymentOptionsIsNotCardWillDoNothing(
        PaymentOption $paymentOption
    ): void {
        $payment = self::createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentOption')
            ->willReturn($paymentOption);

        $payment->expects(self::never())
            ->method('setCardValidation')
            ->with(CardValidationStatus::PENDING);

        $this->providerRuleService->expects(self::never())
            ->method('bestRule');

        $service = $this->createService();

        $service->init($payment);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInitWillCreateCardVerificationChargeAndSetPendingStatus(): void
    {
        $payment = self::createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentOption')
            ->willReturn(PaymentOption::CARD);

        $payment->expects(self::once())
            ->method('setCardValidation')
            ->with(CardValidationStatus::PENDING);

        $provider = Provider::STRIPE;

        $this->providerRuleService->expects(self::atLeast(1))
            ->method('bestRule')
            ->willReturnCallback(function ($p1, $t1, $pr1) use ($payment, $provider): ProviderRule|MockObject|null {
                self::assertEquals($payment, $p1);
                self::assertNull($pr1);

                $rule = $this->createMock(ProviderRule::class);
                $rule->method('getProvider')->willReturn($provider);

                return match ($t1) {
                    CheckoutChargeType::CARD_VALIDATION => $rule,
                    default => null,
                };
            });

        $payment->expects(self::once())
            ->method('addCharge')
            ->with(self::callback(function ($charge) use ($provider): bool {
                self::assertEquals($provider, $charge->getProvider());
                self::assertEquals(CheckoutChargeType::CARD_VALIDATION, $charge->getType());
                self::assertGreaterThanOrEqual(1.00, $charge->getAmount());

                return true;
            }));

        $service = $this->createService();

        $service->init($payment);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testInitWillCreateCardVerificationWithCustomProvider(): void
    {
        $payment = self::createMock(CheckoutPayment::class);
        $payment->expects(self::once())
            ->method('getPaymentOption')
            ->willReturn(PaymentOption::CARD);

        $payment->expects(self::once())
            ->method('setCardValidation')
            ->with(CardValidationStatus::PENDING);

        $provider = Provider::STRIPE;

        $this->providerRuleService->expects(self::never())
            ->method('bestRule');

        $payment->expects(self::once())
            ->method('addCharge')
            ->with(self::callback(function ($charge) use ($provider): bool {
                self::assertEquals($provider, $charge->getProvider());
                self::assertEquals(CheckoutChargeType::CARD_VALIDATION, $charge->getType());
                self::assertGreaterThanOrEqual(1.00, $charge->getAmount());

                return true;
            }));

        $service = $this->createService();

        $service->init($payment, $provider);
    }

    /**
     * @return iterable<string, array{0: PaymentOption}>
     */
    public static function notValidPaymentOptions(): iterable
    {
        foreach (PaymentOption::cases() as $paymentOption) {
            if (!$paymentOption->anyCard()) {
                yield "with payment option $paymentOption->value" => [
                    $paymentOption,
                ];
            }
        }
    }

    private function createService(): CardValidationInitService
    {
        return new CardValidationInitService(
            $this->providerRuleService
        );
    }
}
