<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use App\Api\Exception\ApiRequestValidationException;

final class ValidationExceptionProcessing implements ExceptionProcessingInterface
{
    use ValidationErrorTrait;

    public function supports(?\Throwable $exception): bool
    {
        return $exception instanceof ApiRequestValidationException;
    }

    /**
     * @inheritdoc
     */
    public function process(?\Throwable $exception): array
    {
        if (!$exception instanceof ApiRequestValidationException) {
            throw new \LogicException(
                'This processor can only process instances of ApiRequestValidationException'
            );
        }

        return [$exception->getCode(), $this->getValidationErrors($exception->getErrors())];
    }
}
