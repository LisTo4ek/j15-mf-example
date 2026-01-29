<?php

declare(strict_types=1);

namespace App\Service\GeoService;

use App\Entity\Enum\Country;

class DummyGeoService implements GeoServiceInterface
{
    public const COUNTRY_BY_AIRPORT = [
        'LHR' => Country::GREAT_BRITAIN,
    ];

    public function getCountryByAirportIata(string $iata): ?Country
    {
        return self::COUNTRY_BY_AIRPORT[$iata] ?? null;
    }
}
