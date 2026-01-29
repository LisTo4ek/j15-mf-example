<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Service\Void\Provider;

use App\Domain\Charge\Service\Provider\ArcPayments\ArcPaymentsFlow;
use App\Domain\Charge\Service\Void\Provider\ArcPaymentsVoidService;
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
use Symfony\Component\Uid\Uuid;

final class ArcPaymentsVoidServiceTest extends TestCase
{
    private const string PROVIDER_REF_ID = 'test_provider_ref_id';

    private ArcPaymentsFlow|MockObject|null $flow = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->flow = self::createMock(ArcPaymentsFlow::class);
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
    public function testHasSupportWhenProviderIsArcPaymentsWillReturnTrue(): void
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
    #[DataProvider('notArcPaymentsProviderDataProvider')]
    public function testHasSupportWhenProviderNotArcPaymentsWillReturnFalse(
        Provider $provider,
    ): void {
        $providerCharging = $this->createService();
        $charge = $this->createCharge($provider);

        $result = $providerCharging->hasSupport($charge);

        self::assertFalse($result);
    }

    /**
     * @return iterable<string, array{Provider}>
     */
    public static function notArcPaymentsProviderDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            if (Provider::ARC_PAYMENTS === $provider) {
                continue;
            }

            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }

    private function createService(): ArcPaymentsVoidService
    {
        return new ArcPaymentsVoidService(
            $this->flow
        );
    }

    /**
     * @throws Exception
     */
    private function createCharge(
        Provider $provider = Provider::ARC_PAYMENTS,
        CheckoutChargeStatus $status = CheckoutChargeStatus::OK,
    ): CheckoutCharge {
        $charge = new CheckoutCharge(
            $this->createCheckoutPayment(),
            1000.0,
            $provider
        );

        $charge->setOrderReference(Uuid::v4()->toRfc4122());
        $charge->setProviderRefId(self::PROVIDER_REF_ID);
        $charge->setStatus($status);
        $charge->setCapturedAtNow();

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
