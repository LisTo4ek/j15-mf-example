<?php

declare(strict_types=1);

namespace App\Api\Response;

use Symfony\Component\HttpFoundation\Response;

class ApiPointsCardDeleteResponse extends ApiResponse
{
    public function __construct()
    {
        parent::__construct(Response::HTTP_NO_CONTENT);
    }
}
