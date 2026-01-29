<?php

declare(strict_types=1);

namespace App\HealthCheck\Check;

use App\HealthCheck\Dto\CheckDto;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.healthcheck.check')]
interface CheckInterface
{
    public function check(): CheckDto;
}
