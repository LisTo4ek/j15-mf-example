<?php

declare(strict_types=1);

namespace App\Provider\Amex\Request;

use App\Provider\Amex\Request\Resource\CustomerBrowser;
use App\Provider\Amex\Request\Resource\PaymentCard;
use Symfony\Component\Validator\Constraints as Assert;

class AuthenticatePayerRequest extends AmexRequest
{
    private function __construct(
        public readonly string $orderId,
        public readonly string $transactionId,
        public readonly string $correlationId,
        public readonly string $currency,
        public readonly float $amount,
        #[Assert\Valid]
        public readonly PaymentCard $card,
        #[Assert\Valid]
        public readonly CustomerBrowser $customerBrowser,
        public readonly string $returnUrl,
    ) {
    }

    public static function create(
        string $orderId,
        string $transactionId,
        string $currency,
        float $amount,
        PaymentCard $card,
        CustomerBrowser $customerBrowser,
        string $returnUrl,
    ): self {
        return new self(
            $orderId,
            $transactionId,
            $transactionId,
            $currency,
            $amount,
            $card,
            $customerBrowser,
            $returnUrl
        );
    }
}
