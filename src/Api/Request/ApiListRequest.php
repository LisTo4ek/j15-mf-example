<?php

declare(strict_types=1);

namespace App\Api\Request;

use Symfony\Component\Validator\Constraints as Assert;

abstract class ApiListRequest extends ApiRequest
{
    #[Assert\Type('integer')]
    #[Assert\GreaterThan(0)]
    protected int $limit = 20;

    #[Assert\Type('integer')]
    #[Assert\GreaterThanOrEqual(0)]
    protected int $offset = 0;

    protected string $sortBy = '';

    protected int $sortDir = 1;

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function getOffset(): int
    {
        return $this->offset;
    }

    public function getSortBy(): string
    {
        return $this->sortBy;
    }

    public function getSortDir(): int
    {
        return $this->sortDir;
    }
}
