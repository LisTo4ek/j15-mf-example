<?php

declare(strict_types=1);

namespace App\Api\Response\Resource\Admin;

readonly class ApiAdminPaymentAffirm
{
    public function __construct(
        public int $id,
        public string $orderId,
        public string $affirmCheckoutId,
    ) {
    }
}
