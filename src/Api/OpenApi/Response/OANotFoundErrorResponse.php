<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Response;

use Symfony\Component\HttpFoundation\Response;

final class OANotFoundErrorResponse extends OAErrorResponse
{
    public function __construct()
    {
        parent::__construct(
            Response::HTTP_NOT_FOUND,
            'Not found',
        );
    }
}
