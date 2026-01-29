<?php

declare(strict_types=1);

namespace App\Service\IpService\Builder;

use App\Service\Provider\Builder\ResponseBuilder;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class IpServiceResponseBuilder extends ResponseBuilder
{
    public function __construct(
        IpServiceSerializer $serializer,
        ValidatorInterface $validator,
    ) {
        parent::__construct($serializer, $validator);
    }
}
