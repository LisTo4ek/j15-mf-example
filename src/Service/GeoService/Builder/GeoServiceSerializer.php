<?php

declare(strict_types=1);

namespace App\Service\GeoService\Builder;

use App\Service\Provider\Builder\Dto\SerializerOptions;
use App\Service\Provider\Builder\ProviderSerializer;
use JMS\Serializer\Naming\CamelCaseNamingStrategy;

// TODO: add unit test
class GeoServiceSerializer extends ProviderSerializer
{
    public function __construct()
    {
        parent::__construct(
            new SerializerOptions(new CamelCaseNamingStrategy())
        );
    }
}
