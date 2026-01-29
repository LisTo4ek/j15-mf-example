<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Builder;

use App\Service\Provider\Builder\ResponseBuilder;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AffirmResponseBuilder extends ResponseBuilder
{
    public function __construct(
        AffirmSerializer $serializer,
        ValidatorInterface $validator,
    ) {
        parent::__construct($serializer, $validator);
    }
}
