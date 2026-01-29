<?php

declare(strict_types=1);

namespace App\Provider\Amex\Dto;

final readonly class AmexPaymentsTravelDto
{
    public function __construct(
        public ?string $bookingReference,
        public ?string $agentCode,
        public ?string $agentName,
    ) {
    }
}
