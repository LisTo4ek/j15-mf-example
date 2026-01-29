<?php

declare(strict_types=1);

namespace App\Service\GeoService;

use App\Entity\Enum\Country;

interface GeoServiceInterface
{
    public function getCountryByAirportIata(string $iata): ?Country;
}
