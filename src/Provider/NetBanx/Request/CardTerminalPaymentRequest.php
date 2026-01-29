<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Request;

use App\Provider\NetBanx\Request\Resource\PaymentCard;
use Symfony\Component\Validator\Constraints as Assert;

final class CardTerminalPaymentRequest extends NetBanxRequest
{
    private function __construct(
        #[Assert\NotBlank]
        protected readonly float $amount,
        #[Assert\NotBlank]
        protected readonly string $customerId,
        #[Assert\NotBlank]
        protected readonly PaymentCard $card
    ) {
    }

    public static function create(
        float $amount,
        string $customerId,
        PaymentCard $card
    ): self {
        return new self(
            $amount,
            $customerId,
            $card
        );
    }
}
