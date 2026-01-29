<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Void\Provider;

use App\Domain\Charge\Service\Provider\Paynt\PayntFlow;
use App\Domain\Charge\Service\Void\Provider\PayntVoidService;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class PayntVoidServiceTest extends TestCase
{
    private const string PROVIDER_REF_ID = 'test_provider_ref_id';

    private PayntFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(PayntFlow::class);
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
    public function hasSupportWhenProviderIsPayntWillReturnTrue(): void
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
    #[DataProvider('notPayntProviderDataProvider')]
    public function hasSupportWhenProviderNotPayntWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge(
            CheckoutChargeStatus::AUTHORIZED,
            $provider
        );

        $result = $providerCharging->hasSupport($charge);

        self::assertFalse($result);
    }

    /**
     * @return iterable<string, array{Provider}>
     */
    public static function notPayntProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::PAYNT === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    private function createService(): PayntVoidService
    {
        return new PayntVoidService(
            $this->flow
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        CheckoutChargeStatus $status = CheckoutChargeStatus::AUTHORIZED,
        Provider $provider = Provider::PAYNT,
    ): CheckoutCharge {
        $charge = new CheckoutCharge(
            $this->createCheckoutPayment(),
            1000.0,
            $provider
        );

        $charge->setProviderRefId(self::PROVIDER_REF_ID);
        $charge->setStatus($status);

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
            null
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
