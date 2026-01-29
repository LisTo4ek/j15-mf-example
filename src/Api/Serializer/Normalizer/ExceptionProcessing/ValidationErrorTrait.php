<?php

declare(strict_types=1);

namespace App\Api\Serializer\Normalizer\ExceptionProcessing;

use App\Api\Response\Resource\ApiError;
use Symfony\Component\Serializer\NameConverter\CamelCaseToSnakeCaseNameConverter;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

trait ValidationErrorTrait
{
    /**
     * @param ConstraintViolationListInterface<ConstraintViolationInterface> $errors
     *
     * @return array<ApiError>
     */
    private function getValidationErrors(ConstraintViolationListInterface $errors): array
    {
        return \array_map(
            static function (ConstraintViolationInterface $error): ApiError {
                $nameConverter = new CamelCaseToSnakeCaseNameConverter();
                $property = $nameConverter->normalize($error->getPropertyPath());

                return new ApiError(
                    \sprintf('%s: %s', $property, $error->getMessage()),
                    $property
                );
            },
            \iterator_to_array($errors)
        );
    }
}
