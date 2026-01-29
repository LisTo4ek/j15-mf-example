<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Command;

use App\Provider\TotalProcessing\Dto\TpCardDto;
use App\Provider\TotalProcessing\Dto\TpCustomerDto;

final readonly class TpPaymentCommand
{
    public function __construct(
        public string $orderId,
        public float $amount,
        public string $currency,
        public TpCardDto $card,
        public ?TpCustomerDto $customer,
        public string $challengeIndicator,
    ) {
    }
}
