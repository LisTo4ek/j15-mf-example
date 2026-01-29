<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Void\Provider;

use App\Domain\Charge\Service\Provider\Affirm\AffirmFlow;
use App\Domain\Charge\Service\Void\Provider\AffirmVoidService;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\Entity\PaymentAffirm;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class AffirmVoidServiceTest extends TestCase
{
    private const string ORDER_ID = 'test_order_id';
    private const string AFFIRM_CHECKOUT_ID = 'test_checkout_id';

    private AffirmFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(AffirmFlow::class);
    }

    protected function tearDown(): void
    {
        $this->flow = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testHasSupportWhenProviderIsAffirmWillReturnTrue(): void
    {
        $providerCharging = $this->createService();
        $charge = $this->createCharge();

        $result = $providerCharging->hasSupport($charge);

        self::assertTrue($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('notAffirmProviderDataProvider')]
    public function testHasSupportWhenProviderNotAffirmWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge(
            $provider
        );

        $result = $providerCharging->hasSupport($charge);

        self::assertFalse($result);
    }

    /**
     * @return iterable<string, array{Provider}>
     */
    public static function notAffirmProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::AFFIRM === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    private function createService(): AffirmVoidService
    {
        return new AffirmVoidService(
            $this->flow
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        Provider $provider = Provider::AFFIRM,
    ): CheckoutCharge {
        $charge = new CheckoutCharge(
            $this->createCheckoutPayment(),
            1000.0,
            $provider
        );

        $charge->setStatus(CheckoutChargeStatus::AUTHORIZED);

        return $charge;
    }

    /**
     * @throws Exception
     */
    private function createCheckoutPayment(): CheckoutPayment
    {
        return new CheckoutPayment(
            $this->createCheckout(),
            PaymentOption::CARD,
            1000.0,
            null,
            null,
            null,
            new PaymentAffirm(self::ORDER_ID, self::AFFIRM_CHECKOUT_ID)
        );
    }

    /**
     * @throws Exception
     */
    private function createCheckout(): Checkout
    {
        $checkout = self::createMock(Checkout::class);

        $checkout->method('getCurrency')
            ->willReturn(Currency::USD);

        return $checkout;
    }
}
