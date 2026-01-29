<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Charge\Service\ProviderRule\ProviderRuleServiceInterface;
use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy\PayByBankPaymentOptionStrategy;
use App\Entity\Checkout;
use App\Entity\CheckoutTrip;
use App\Entity\CheckoutTripSegment;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Country;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use App\Service\GeoService\GeoServiceInterface;
use App\Service\IpService\IpServiceInterface;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class PayByBankPaymentOptionStrategyTest extends TestCase
{
    private GeoServiceInterface|MockObject|null $geoService = null;
    private IpServiceInterface|MockObject|null $ipService = null;
    private ProviderRuleServiceInterface|MockObject|null $providerRuleService = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->geoService = $this->createMock(GeoServiceInterface::class);
        $this->ipService = $this->createMock(IpServiceInterface::class);
        $this->providerRuleService = $this->createMock(ProviderRuleServiceInterface::class);
    }

    protected function tearDown(): void
    {
        $this->geoService = null;
        $this->ipService = null;
        $this->providerRuleService = null;
        parent::tearDown();
    }

    #[Test]
    public function testGetPaymentOptionWillReturnPaymentOptionPayByBank(): void
    {
        $strategy = $this->createStrategy();

        self::assertSame(PaymentOption::PAY_BY_BANK, $strategy->getPaymentOption());
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('availableDataProvider')]
    public function testAvailableWillReturnTrue(
        Currency $currency,
        CheckoutFlowType $flowType,
        ?Country $ipAddressCountry,
        string $origin,
        string $destination,
        int $geoServiceCalls,
        int $ipServiceCalls,
        bool $isAvailable,
        bool $expected,
    ): void {
        $strategy = $this->createStrategy();

        $checkout = $this->createMock(Checkout::class);
        $checkout->method('getCurrency')->willReturn($currency);
        $checkout->method('getFlowType')->willReturn($flowType);
        $checkoutTripSegment = $this->createMock(CheckoutTripSegment::class);
        $checkoutTripSegment->method('getOrigin')->willReturn($origin);
        $checkoutTripSegment->method('getDestination')->willReturn($destination);
        $checkoutTrip = $this->createMock(CheckoutTrip::class);
        $checkoutTrip->method('getSegments')->willReturn(new ArrayCollection([$checkoutTripSegment]));
        $checkout->method('getTrip')->willReturn($checkoutTrip);

        $this->providerRuleService->method('isAvailable')->willReturn($isAvailable);

        $this->geoService->expects(self::exactly($geoServiceCalls))
            ->method('getCountryByAirportIata')
            ->willReturnMap([
                [$origin, Country::tryFrom($origin)],
                [$destination, Country::tryFrom($destination)],
            ]);

        $this->ipService->expects(self::exactly($ipServiceCalls))
            ->method('getCountryByIp')
            ->willReturn($ipAddressCountry);

        $available = $strategy->available($checkout);

        self::assertEquals($expected, $available);
    }

    /**
     * @return iterable<string, array{Currency, CheckoutFlowType, ?Country, string, string, int, int, bool, bool}>
     */
    public static function availableDataProvider(): iterable
    {
        yield 'GBP currency and checkout flow type ONLINE' => [
            Currency::GBP,
            CheckoutFlowType::ONLINE,
            Country::URUGUAY,
            Country::URUGUAY->value,
            Country::PARAGUAY->value,
            0,
            0,
            true,
            true,
        ];

        yield 'GBP currency and checkout flow type ONLINE but not available' => [
            Currency::GBP,
            CheckoutFlowType::ONLINE,
            Country::URUGUAY,
            Country::URUGUAY->value,
            Country::PARAGUAY->value,
            0,
            0,
            false,
            false,
        ];

        yield 'GBP currency and checkout flow type OFFLINE' => [
            Currency::GBP,
            CheckoutFlowType::OFFLINE,
            Country::URUGUAY,
            Country::URUGUAY->value,
            Country::PARAGUAY->value,
            0,
            0,
            false,
            false,
        ];

        yield 'GB origin airport' => [
            Currency::UAH,
            CheckoutFlowType::ONLINE,
            Country::URUGUAY,
            Country::GREAT_BRITAIN->value,
            Country::PARAGUAY->value,
            0,
            0,
            false,
            false,
        ];

        yield 'GB destination airport' => [
            Currency::UAH,
            CheckoutFlowType::ONLINE,
            Country::URUGUAY,
            Country::PARAGUAY->value,
            Country::GREAT_BRITAIN->value,
            0,
            0,
            false,
            false,
        ];

        yield 'GB IP address' => [
            Currency::UAH,
            CheckoutFlowType::ONLINE,
            Country::GREAT_BRITAIN,
            Country::PARAGUAY->value,
            Country::URUGUAY->value,
            0,
            0,
            false,
            false,
        ];

        yield 'unknown IP address' => [
            Currency::UAH,
            CheckoutFlowType::ONLINE,
            null,
            Country::PARAGUAY->value,
            Country::URUGUAY->value,
            0,
            0,
            false,
            false,
        ];

        yield 'not GB' => [
            Currency::UAH,
            CheckoutFlowType::ONLINE,
            Country::PARAGUAY,
            Country::PARAGUAY->value,
            Country::URUGUAY->value,
            0,
            0,
            false,
            false,
        ];
    }

    private function createStrategy(): PayByBankPaymentOptionStrategy
    {
        return new PayByBankPaymentOptionStrategy(
            $this->geoService,
            $this->ipService,
            $this->providerRuleService,
        );
    }
}
