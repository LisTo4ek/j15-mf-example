<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Response;

use Symfony\Component\HttpFoundation\Response;

final class OAValidationRequestErrorResponse extends OAErrorResponse
{
    public function __construct()
    {
        parent::__construct(
            Response::HTTP_PRECONDITION_FAILED,
            'Validation error.',
        );
    }
}
