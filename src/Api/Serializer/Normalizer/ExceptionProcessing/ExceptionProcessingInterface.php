<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use App\Api\Response\Resource\ApiError;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.api.serializer.normalizer.exception_processing')]
interface ExceptionProcessingInterface
{
    public function supports(?\Throwable $exception): bool;

    /**
     * @return array{0: int, 1: array<ApiError>}
     */
    public function process(?\Throwable $exception): array;
}
