<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

class ApiAdminReport
{
    public function __construct(
        public int $id,
        public string $type,
        public string $status,
    ) {
    }
}
