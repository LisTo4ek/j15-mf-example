<?php

declare(strict_types=1);

namespace App\Api\Response;

use App\Api\Response\Resource\ApiError;
use JMS\Serializer\Annotation as JMS;

class ApiErrorResponse extends ApiResponse
{
    /** @var array<ApiError> */
    #[JMS\Type('array<' . ApiError::class . '>')]
    #[JMS\Inline]
    protected array $errors = [];

    public function addError(ApiError $error): void
    {
        $this->errors[] = $error;
    }
}
