<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Exception\ValidationFailedException;

final readonly class ValidatorValidationFailedExceptionProcessing implements ExceptionProcessingInterface
{
    use ValidationErrorTrait;

    public function supports(?\Throwable $exception): bool
    {
        return $exception instanceof ValidationFailedException;
    }

    /**
     * @inheritdoc
     */
    public function process(?\Throwable $exception): array
    {
        if (!$exception instanceof ValidationFailedException) {
            throw new \LogicException('This processor can process only ValidationFailedException');
        }

        return [Response::HTTP_PRECONDITION_FAILED, $this->getValidationErrors($exception->getViolations())];
    }
}
