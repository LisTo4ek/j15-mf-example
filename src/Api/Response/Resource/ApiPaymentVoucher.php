<?php

declare(strict_types=1);

namespace App\Api\Response\Resource;

final readonly class ApiPaymentVoucher
{
    public function __construct(
        public string $code,
    ) {
    }
}
