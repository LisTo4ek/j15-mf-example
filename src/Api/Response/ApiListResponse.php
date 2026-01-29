<?php

declare(strict_types=1);

namespace App\Api\Response;

abstract class ApiListResponse extends ApiResponse
{
    public function __construct(
        protected int $limit,
        protected int $offset,
        protected int $total,
        int $code,
    ) {
        parent::__construct($code);
    }
}
