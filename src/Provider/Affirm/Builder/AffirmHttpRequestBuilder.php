<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Builder;

use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\UserAgentProvider;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AffirmHttpRequestBuilder extends HttpRequestBuilder
{
    public function __construct(
        AffirmSerializer $serializer,
        ValidatorInterface $validator,
        UserAgentProvider $userAgentProvider,
    ) {
        parent::__construct($serializer, $validator, $userAgentProvider);
    }
}
