<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use App\Api\Response\Resource\ApiError;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

final readonly class ExceptionProcessingService
{
    /** @param array<ExceptionProcessingInterface> $exceptionProcessing */
    public function __construct(
        #[AutowireIterator('app.api.serializer.normalizer.exception_processing')]
        private iterable $exceptionProcessing,
        private HttpExceptionProcessingService $httpExceptionProcessingService,
    ) {
    }

    /**
     * @return array{0: int, 1: array<ApiError>}
     */
    public function process(mixed $object, ?\Throwable $exception): array
    {
        foreach ($this->exceptionProcessing as $processor) {
            if ($processor->supports($exception)) {
                return $processor->process($exception);
            }
        }

        return $this->httpExceptionProcessingService->process($object);
    }
}
