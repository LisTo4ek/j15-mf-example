<?php

declare(strict_types=1);

namespace App\MessageBus\Processor;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\DependencyInjection\EnvVarProcessorInterface;

#[AutoconfigureTag('container.env_var_processor')]
class WorkerIdEnvVarProcessor implements EnvVarProcessorInterface
{
    public function getEnv(string $prefix, string $name, \Closure $getEnv): mixed
    {
        $env = $getEnv($name);

        return ($env ?? 'worker') . '_' . \uniqid();
    }

    /**
     * @return array{worker: string}
     */
    public static function getProvidedTypes(): array
    {
        return [
            'worker' => 'string',
        ];
    }
}
