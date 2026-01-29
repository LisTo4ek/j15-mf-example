<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Response;

use Symfony\Component\HttpFoundation\Response;

final class OAServerErrorResponse extends OAErrorResponse
{
    public function __construct()
    {
        parent::__construct(
            Response::HTTP_INTERNAL_SERVER_ERROR,
            'Server error',
        );
    }
}
