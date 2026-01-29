<?php

declare(strict_types=1);

namespace App\Service\IpService;

use App\Entity\Enum\Country;

class DummyIpService implements IpServiceInterface
{
    private const COUNTRY_BY_IP = [
        '1.1.1.1' => Country::GREAT_BRITAIN,
    ];

    public function getCountryByIp(string $ip): ?Country
    {
        return self::COUNTRY_BY_IP[$ip] ?? null;
    }
}
