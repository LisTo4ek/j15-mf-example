<?php

declare(strict_types=1);

namespace App\Service\UserService\Builder;

use App\Service\Provider\Builder\Dto\SerializerOptions;
use App\Service\Provider\Builder\ProviderSerializer;
use JMS\Serializer\Naming\IdenticalPropertyNamingStrategy;

class UserServiceSerializer extends ProviderSerializer
{
    public function __construct()
    {
        parent::__construct(
            new SerializerOptions(new IdenticalPropertyNamingStrategy())
        );
    }
}
