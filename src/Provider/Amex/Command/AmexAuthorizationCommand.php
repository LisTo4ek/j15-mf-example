<?php

declare(strict_types=1);

namespace App\Provider\Amex\Command;

use App\Provider\Amex\Dto\AmexAddressDto;
use App\Provider\Amex\Dto\AmexCardDto;
use App\Provider\Amex\Dto\AmexCustomerDto;
use App\Provider\Amex\Dto\AmexPassengerDto;
use App\Provider\Amex\Dto\AmexPaymentsTravelDto;

final readonly class AmexAuthorizationCommand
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
        public AmexAddressDto $address,
        public AmexCustomerDto $customer,
        public ?AmexPaymentsTravelDto $travel,
        public ?string $documentType,
        public ?array $passengers,
    ) {
    }
}
