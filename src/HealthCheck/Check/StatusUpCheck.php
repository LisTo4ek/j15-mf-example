<?php

declare(strict_types=1);

namespace App\HealthCheck\Check;

use App\HealthCheck\Dto\CheckDto;

readonly class StatusUpCheck implements CheckInterface
{
    public function check(): CheckDto
    {
        return new CheckDto('status', true, 'up');
    }
}
