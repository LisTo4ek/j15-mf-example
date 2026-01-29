<?php

declare(strict_types=1);

namespace App\Api\Resolver\Attribute;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString as SymfonyMapQueryString;
use Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestPayloadValueResolver;
use Symfony\Component\Validator\Constraints\GroupSequence;

#[\Attribute(\Attribute::TARGET_PARAMETER)]
final class MapQueryString extends SymfonyMapQueryString
{
    public function __construct(
        array $serializationContext = [],
        string|GroupSequence|array|null $validationGroups = null,
        string $resolver = RequestPayloadValueResolver::class,
        int $validationFailedStatusCode = Response::HTTP_PRECONDITION_FAILED,
    ) {
        parent::__construct($serializationContext, $validationGroups, $resolver, $validationFailedStatusCode);
    }
}
