<?php

declare(strict_types=1);

namespace App\HealthCheck;

use App\HealthCheck\Check\CheckInterface;
use App\HealthCheck\Dto\ResponseDto;
use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

readonly class HealthCheckService
{
    /** @param iterable<CheckInterface> $checks */
    public function __construct(
        #[TaggedIterator(tag: 'app.healthcheck.check')] private iterable $checks,
    ) {
    }

    public function check(): ResponseDto
    {
        $results = [];
        foreach ($this->checks as $check) {
            $results[] = $check->check();
        }

        return new ResponseDto($results);
    }
}
