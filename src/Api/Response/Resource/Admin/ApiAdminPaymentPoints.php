<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

readonly class ApiAdminPaymentPoints
{
    public function __construct(
        public int $id,
        public string $type,
        public int $quantity,
    ) {
    }
}
