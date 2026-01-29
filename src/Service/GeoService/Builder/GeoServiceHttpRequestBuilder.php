<?php

declare(strict_types=1);

namespace App\Service\GeoService\Builder;

use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\UserAgentProvider;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class GeoServiceHttpRequestBuilder extends HttpRequestBuilder
{
    public function __construct(
        GeoServiceSerializer $serializer,
        ValidatorInterface $validator,
        UserAgentProvider $userAgentProvider,
    ) {
        parent::__construct($serializer, $validator, $userAgentProvider);
    }
}
