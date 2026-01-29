<?php

declare(strict_types=1);

namespace App\Service\Provider\Builder\Dto;

use JMS\Serializer\Naming\PropertyNamingStrategyInterface;

readonly class SerializerOptions
{
    public function __construct(
        public ?PropertyNamingStrategyInterface $propertyNamingStrategy = null,
    ) {
    }
}
