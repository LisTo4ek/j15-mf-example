<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Exception\ValidationFailedException;

final readonly class ValidationFailedExceptionProcessing implements ExceptionProcessingInterface
{
    use ValidationErrorTrait;

    public function supports(?\Throwable $exception): bool
    {
        return $exception instanceof ValidationFailedException;
    }

    public function process(?\Throwable $exception): array
    {
        if (!$exception instanceof ValidationFailedException) {
            throw new \LogicException('This processor can only process ValidationFailedException');
        }

        return [Response::HTTP_UNPROCESSABLE_ENTITY, $this->getValidationErrors($exception->getViolations())];
    }
}
