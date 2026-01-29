<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

final readonly class ApiPaymentPoints
{
    public function __construct(
        public int $id,
        public string $type,
        public int $quantity,
    ) {
    }
}
