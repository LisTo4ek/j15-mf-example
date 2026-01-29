<?php

declare(strict_types=1);

namespace App\Api\Response;

use JMS\Serializer\Annotation as JMS;
use Symfony\Component\HttpFoundation\Response;

abstract class ApiResponse
{
    public function __construct(
        #[JMS\Exclude]
        protected int $code = Response::HTTP_OK
    ) {
    }

    public function getCode(): int
    {
        return $this->code;
    }
}
