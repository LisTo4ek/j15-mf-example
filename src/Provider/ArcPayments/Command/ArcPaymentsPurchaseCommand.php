<?php

declare(strict_types=1);

namespace App\Provider\ArcPayments\Command;

use App\Provider\Amex\Dto\AmexCardDto;
use App\Provider\Amex\Dto\AmexPassengerDto;
use App\Provider\Amex\Dto\AmexPaymentsTravelDto;

final readonly class ArcPaymentsPurchaseCommand
{
    /**
     * @param array<AmexPassengerDto>|null $passengers
     */
    public function __construct(
        public string $orderId,
        public string $transactionId,
        public ?string $transactionReference,
        public float $amount,
        public string $currency,
        public AmexCardDto $card,
        public AmexPaymentsTravelDto $travel,
        public ?string $paymentsDocumentType,
        public ?array $passengers,
    ) {
    }
}
