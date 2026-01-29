<?php

declare(strict_types=1);

namespace App\Api\Exception;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ApiRequestValidationException extends ApiException
{
    public function __construct(
        private readonly ConstraintViolationListInterface $errors,
        int $code = Response::HTTP_PRECONDITION_FAILED,
    ) {
        parent::__construct('Validation errors.', $code);
    }

    public function getErrors(): ConstraintViolationListInterface
    {
        return $this->errors;
    }
}
