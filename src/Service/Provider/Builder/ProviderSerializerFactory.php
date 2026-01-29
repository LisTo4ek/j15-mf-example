<?php

declare(strict_types=1);

namespace App\Service\Provider\Builder;

use App\Service\Provider\Builder\Dto\SerializerOptions;

class ProviderSerializerFactory
{
    public function create(
        SerializerOptions $options
    ): ProviderSerializer {
        return new ProviderSerializer(
            $options,
        );
    }
}
