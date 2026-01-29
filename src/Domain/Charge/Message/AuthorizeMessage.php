<?php

declare(strict_types=1);

namespace App\Domain\Charge\Message;

use App\Domain\Validation as Assert;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

readonly class AuthorizeMessage implements MessageInterface, LockObjectMessageInterface
{
    final private function __construct(
        #[Assert\ContainsValidStatus(expectedStatuses: [CheckoutChargeStatus::CREATED])]
        public CheckoutCharge $charge,
        public ?string $returnUrl,
        #[Assert\ContainsValidProvider]
        public ?Provider $provider
    ) {
    }

    public static function create(CheckoutCharge $charge, ?string $returnUrl, ?Provider $provider = null): static
    {
        return new static($charge, $returnUrl, $provider);
    }

    public function getLockObject(): CheckoutCharge
    {
        return $this->charge;
    }
}
