<?php

declare(strict_types=1);

namespace App\Api\Resolver\Attribute;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload as SymfonyMapRequestPayload;
use Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestPayloadValueResolver;
use Symfony\Component\Validator\Constraints\GroupSequence;

#[\Attribute(\Attribute::TARGET_PARAMETER)]
final class MapRequestPayload extends SymfonyMapRequestPayload
{
    public function __construct(
        array|string|null $acceptFormat = null,
        array $serializationContext = [],
        string|GroupSequence|array|null $validationGroups = null,
        string $resolver = RequestPayloadValueResolver::class,
        int $validationFailedStatusCode = Response::HTTP_PRECONDITION_FAILED,
        ?string $type = null,
    ) {
        parent::__construct(
            acceptFormat: $acceptFormat,
            serializationContext: $serializationContext,
            validationGroups: $validationGroups,
            resolver: $resolver,
            validationFailedStatusCode: $validationFailedStatusCode,
            type: $type,
        );
    }
}
