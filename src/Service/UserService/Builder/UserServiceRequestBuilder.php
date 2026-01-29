<?php

declare(strict_types=1);

namespace App\Service\UserService\Builder;

use App\Service\Provider\Builder\HttpRequestBuilder;
use App\Service\Provider\UserAgentProvider;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserServiceRequestBuilder extends HttpRequestBuilder
{
    public function __construct(
        UserServiceSerializer $serializer,
        ValidatorInterface $validator,
        UserAgentProvider $userAgentProvider,
    ) {
        parent::__construct($serializer, $validator, $userAgentProvider);
    }
}
