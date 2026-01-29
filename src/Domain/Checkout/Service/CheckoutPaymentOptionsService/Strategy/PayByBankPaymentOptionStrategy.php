<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Charge\Service\ProviderRule\ProviderRuleServiceInterface;
use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\CheckoutPaymentOptionsServiceInterface;
use App\Entity\Checkout;
// use App\Entity\CheckoutTrip;
// use App\Entity\Enum\Country;
use App\Entity\Enum\PaymentOption;
use App\Service\GeoService\GeoService;
use App\Service\GeoService\GeoServiceInterface;
use App\Service\IpService\IpService;
use App\Service\IpService\IpServiceInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final readonly class PayByBankPaymentOptionStrategy implements CheckoutPaymentOptionsServiceInterface
{
    //    /**
    //     * @var array<Country>
    //     */
    //    private const ALLOWED_COUNTRIES = [
    //        // Country::GREAT_BRITAIN, // TODO: temp disabled
    //    ];

    public function __construct(
        #[Autowire(service: GeoService::class)]
        private GeoServiceInterface $geoService,
        #[Autowire(service: IpService::class)]
        private IpServiceInterface $ipService,
        private ProviderRuleServiceInterface $providerRuleService,
    ) {
    }

    public function getPaymentOption(): PaymentOption
    {
        return PaymentOption::PAY_BY_BANK;
    }

    public function getGeoService(): GeoServiceInterface
    {
        return $this->geoService;
    }

    public function getIpService(): IpServiceInterface
    {
        return $this->ipService;
    }

    public function getProviderRuleService(): ProviderRuleServiceInterface
    {
        return $this->providerRuleService;
    }

    public function available(Checkout $checkout): bool
    {
        if (!$this->providerRuleService->isAvailable($checkout, $this->getPaymentOption())) {
            return false;
        }

        //        if (self::ALLOWED_COUNTRIES === []) {
        return true;
        //        }

        //        if ($this->hasCountryByTrip($checkout->getTrip())) {
        //            return true;
        //        }
        //
        //        $countryByIp = $this->ipService->getCountryByIp($checkout->getIp());
        //        if ($this->isCountryAllowed($countryByIp)) {
        //            return true;
        //        }
        //
        //        return false;
    }

    //    private function hasCountryByTrip(CheckoutTrip $trip): bool
    //    {
    //        foreach ($trip->getSegments() as $segment) {
    //            $airportCountry = $this->geoService->getCountryByAirportIata($segment->getOrigin());
    //            if ($this->isCountryAllowed($airportCountry)) {
    //                return true;
    //            }
    //
    //            $airportCountry = $this->geoService->getCountryByAirportIata($segment->getDestination());
    //            if ($this->isCountryAllowed($airportCountry)) {
    //                return true;
    //            }
    //        }
    //
    //        return false;
    //    }
    //
    //    private function isCountryAllowed(Country $country): bool
    //    {
    //        return \in_array($country, self::ALLOWED_COUNTRIES, true);
    //    }
}
