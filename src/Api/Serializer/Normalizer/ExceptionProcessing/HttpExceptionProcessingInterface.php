<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.api.serializer.normalizer.http_exception_processing')]
interface HttpExceptionProcessingInterface
{
    public function supports(mixed $object): bool;

    /**
     * @return array{0: int, 1: string}
     */
    public function process(mixed $object): array;
}
