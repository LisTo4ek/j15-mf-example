<?php

declare(strict_types=1);

namespace App\Api\Mapping\Resource\Admin;

use App\Api\Response\Resource\Admin\ApiAdminProvider;
use App\Entity\Enum\Provider;
use AutoMapperPlus\AutoMapperPlusBundle\AutoMapperConfiguratorInterface;
use AutoMapperPlus\Configuration\AutoMapperConfigInterface;

final readonly class ApiAdminProviderMapping implements AutoMapperConfiguratorInterface
{
    public function configure(AutoMapperConfigInterface $config): void
    {
        $this->fromProvider($config);
    }

    private function fromProvider(AutoMapperConfigInterface $config): void
    {
        $config->registerMapping(Provider::class, ApiAdminProvider::class)
            ->forMember(
                'code',
                static fn (Provider $provider): string => $provider->value
            )
            ->forMember(
                'name',
                static fn (Provider $provider): string => $provider->getName()
            )
            ->forMember(
                'active',
                static fn (Provider $provider): bool => $provider->isActive()
            )
            ->forMember(
                'supports',
                static fn (Provider $provider): array => [
                    'terminal' => $provider->supportsTerminal(),
                    'card' => $provider->supportsCard(),
                ]
            );
    }
}
