<?php

declare(strict_types=1);

namespace App\Service\GeoService\Builder;

use App\Service\Provider\Builder\ResponseBuilder;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class GeoServiceResponseBuilder extends ResponseBuilder
{
    public function __construct(
        GeoServiceSerializer $serializer,
        ValidatorInterface $validator,
    ) {
        parent::__construct($serializer, $validator);
    }
}
