<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Dto;

use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\Currency;

final readonly class CheckoutCreateDto
{
    public function __construct(
        public ?string $refId,
        public ?CheckoutFlowType $flowType,
        public ?bool $isRevenue,
        public string $locale,
        public string $ip,
        public string $userAgent,
        public float $amount,
        public Currency $currency,
        public ?string $pqId = null,
    ) {
    }
}
