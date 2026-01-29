<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Message;

use App\Domain\Validation\ContainsNotEmptyCheckoutItems;
use App\Domain\Validation\ContainsNotEmptyCheckoutPayments;
use App\Domain\Validation\ContainsValidBillingAddress;
use App\Domain\Validation\ContainsValidBillingContact;
use App\Domain\Validation\ContainsValidCheckoutPaymentsAmount;
use App\Domain\Validation\ContainsValidStatus;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Provider;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;

final readonly class CheckoutChargeMessage implements MessageInterface, LockObjectMessageInterface
{
    private function __construct(
        #[ContainsValidStatus(expectedStatuses: [CheckoutStatus::CREATED])]
        #[ContainsNotEmptyCheckoutPayments]
        #[ContainsNotEmptyCheckoutItems]
        #[ContainsValidCheckoutPaymentsAmount]
        #[ContainsValidBillingAddress]
        #[ContainsValidBillingContact]
        public Checkout $checkout,
        public bool $auto,
        public ?string $returnUrl,
        public ?Provider $validationProvider,
    ) {
    }

    public static function create(
        Checkout $checkout,
        bool $auto,
        ?string $returnUrl,
        ?Provider $validationProvider = null,
    ): self {
        return new self($checkout, $auto, $returnUrl, $validationProvider);
    }

    public function getLockObject(): Checkout
    {
        return $this->checkout;
    }
}
