<?php

declare(strict_types=1);

namespace App\Service\UserService\Builder;

use App\Service\Provider\Builder\ResponseBuilder;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserServiceResponseBuilder extends ResponseBuilder
{
    public function __construct(
        UserServiceSerializer $serializer,
        ValidatorInterface $validator,
    ) {
        parent::__construct($serializer, $validator);
    }
}
