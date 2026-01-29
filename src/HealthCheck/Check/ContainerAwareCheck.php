<?php

declare(strict_types=1);

namespace App\HealthCheck\Check;

use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\KernelInterface;

abstract readonly class ContainerAwareCheck implements CheckInterface
{
    protected ContainerInterface $container;

    public function __construct(
        KernelInterface $kernel
    ) {
        $this->container = $kernel->getContainer();
    }
}
