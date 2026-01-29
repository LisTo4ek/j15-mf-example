<?php

declare(strict_types=1);

namespace App\Provider\Amex\Command;

use App\Provider\Amex\Dto\AmexPassengerDto;
use App\Provider\Amex\Dto\AmexPaymentsTravelDto;

final readonly class AmexCaptureCommand
{
    /**
     * @param array<AmexPassengerDto>|null $passengers
     */
    public function __construct(
        public string $orderId,
        public string $transactionId,
        public string $transactionReference,
        public float $amount,
        public string $currency,
        public ?AmexPaymentsTravelDto $travel,
        public ?string $documentType,
        public ?array $passengers,
    ) {
    }
}
