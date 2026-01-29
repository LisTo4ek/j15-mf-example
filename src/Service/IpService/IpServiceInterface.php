<?php

declare(strict_types=1);

namespace App\Service\IpService;

use App\Entity\Enum\Country;

interface IpServiceInterface
{
    public function getCountryByIp(string $ip): ?Country;
}
