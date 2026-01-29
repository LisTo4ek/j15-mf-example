<?php

declare(strict_types=1);

namespace App\Provider\Amex\Command;

use App\Provider\Amex\Dto\AmexAddressDto;
use App\Provider\Amex\Dto\AmexCardDto;
use App\Provider\Amex\Dto\AmexCustomerDto;

final readonly class AmexAuthenticationCommand
{
    public function __construct(
        public string $orderId,
        public string $transactionId,
        public float $amount,
        public string $currency,
        public AmexCardDto $card,
        public AmexAddressDto $address,
        public AmexCustomerDto $customer,
    ) {
    }
}
