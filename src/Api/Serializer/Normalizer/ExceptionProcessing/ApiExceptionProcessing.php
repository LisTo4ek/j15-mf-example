<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use App\Api\Exception\ApiException;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem(priority: 10)]
final readonly class ApiExceptionProcessing implements HttpExceptionProcessingInterface
{
    public function supports(mixed $object): bool
    {
        if (\method_exists($object, 'getClass')) {
            $className = $object->getClass();
        } else {
            $className = $object::class;
        }

        return \is_a($className, ApiException::class, true);
    }

    public function process(mixed $object): array
    {
        return [(int) $object->getCode(), $object->getMessage()];
    }
}
