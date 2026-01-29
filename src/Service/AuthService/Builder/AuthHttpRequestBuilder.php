<?php

declare(strict_types=1);

namespace App\Service\AuthService\Builder;

use App\Service\Provider\Builder\Dto\SerializerOptions;
use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\Builder\ProviderSerializerFactory;
use App\Service\Provider\UserAgentProvider;
use JMS\Serializer\Naming\CamelCaseNamingStrategy;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AuthHttpRequestBuilder extends HttpRequestBuilder
{
    public function __construct(
        ProviderSerializerFactory $serializerFactory,
        ValidatorInterface $validator,
        UserAgentProvider $userAgentProvider,
    ) {
        $providerSerializer = $serializerFactory->create(
            new SerializerOptions(
                new CamelCaseNamingStrategy(),
            )
        );

        parent::__construct($providerSerializer, $validator, $userAgentProvider);
    }
}
