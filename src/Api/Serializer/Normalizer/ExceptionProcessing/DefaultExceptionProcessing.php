<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;
use Symfony\Component\HttpFoundation\Response;

#[AsTaggedItem(priority: 0)]
final readonly class DefaultExceptionProcessing implements HttpExceptionProcessingInterface
{
    public function supports(mixed $object): bool
    {
        return true;
    }

    public function process(mixed $object): array
    {
        return [Response::HTTP_INTERNAL_SERVER_ERROR, 'Server error.'];
    }
}
