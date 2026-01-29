<?php

declare(strict_types=1);

namespace App\Domain\Refund\Message;

use App\Domain\Validation\ContainsValidAmountToBeRefunded;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Provider;
use App\MessageBus\MessageInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class RefundCreateMessage implements MessageInterface
{
    private function __construct(
        #[ContainsValidStatus(expectedStatuses: [CheckoutStatus::OK])]
        public Checkout $checkout,
        #[Assert\NotBlank]
        #[ContainsValidStatus(expectedStatuses: [CheckoutChargeStatus::OK, CheckoutChargeStatus::AUTO_CAPTURED])]
        public ?CheckoutCharge $charge,
        #[ContainsValidAmountToBeRefunded]
        public float $amount,
        public Provider $provider,
        public ?Uuid $idempotencyKey,
    ) {
    }

    public static function create(
        Checkout $checkout,
        ?CheckoutCharge $charge,
        float $amount,
        Provider $provider,
        ?Uuid $idempotencyKey = null,
    ): self {
        return new self($checkout, $charge, $amount, $provider, $idempotencyKey);
    }
}
