<?php

declare(strict_types=1);

namespace App\Api\Response;

use Symfony\Component\HttpFoundation\Response;

class ApiAdminDecryptResponse extends ApiResponse
{
    public function __construct(
        protected ?string $value,
        int $code = Response::HTTP_OK,
    ) {
        parent::__construct($code);
    }
}
