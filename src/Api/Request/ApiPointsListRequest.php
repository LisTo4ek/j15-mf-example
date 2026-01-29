<?php

declare(strict_types=1);

namespace App\Api\Request;

class ApiPointsListRequest extends ApiListRequest
{
    protected ?int $active = null;

    protected string $sortBy = 'type';

    protected int $sortDir = 0;
}
