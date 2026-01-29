<?php

declare(strict_types=1);

namespace App\HealthCheck\Check;

use App\HealthCheck\Dto\CheckDto;

readonly class EnvCheck extends ContainerAwareCheck
{
    private const NAME = 'env';

    public function check(): CheckDto
    {
        try {
            $env = (string) $this->container->getParameter('kernel.environment');
            $version = (string) \getenv('APP_VERSION');
            $kernelVersion = (string) $this->container->getParameter('app.kernel.environment');
        } catch (\Throwable $e) {
            return new CheckDto(self::NAME, false, $e->getMessage());
        }

        return new CheckDto(
            self::NAME,
            true,
            \sprintf('%s:%s:%s', $env, $version, $kernelVersion)
        );
    }
}
