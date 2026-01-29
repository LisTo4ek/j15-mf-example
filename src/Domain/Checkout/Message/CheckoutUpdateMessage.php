<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Message;

use App\Domain\Checkout\Dto\AddressDto;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Dto\ContactDto;
use App\Domain\Checkout\Dto\TripDto;
use App\Domain\Validation as Assert;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\MessageBus\LockObjectMessageInterface;
use App\MessageBus\MessageInterface;
use Symfony\Component\Validator\Constraints\Valid;

final class CheckoutUpdateMessage implements MessageInterface, LockObjectMessageInterface
{
    private function __construct(
        #[Assert\ContainsValidStatus(expectedStatuses: [CheckoutStatus::CREATED])]
        public readonly Checkout $checkout,
        public ?TripDto $trip = null,
        public ?ContactDto $billingContact = null,
        public ?AddressDto $billingAddress = null,
        /** @var array<CheckoutItemDto>|null */
        #[Assert\ContainsNotEmptyItems]
        #[Assert\ContainsValidItemsAmount]
        public ?array $items = null,
        /** @var array<CheckoutPaymentDto>|null */
        #[Valid]
        #[Assert\ContainsValidPaymentOptions]
        public ?array $payments = null,
        public ?string $pqId = null,
    ) {
    }

    /**
     * @param array<CheckoutItemDto>|null    $items
     * @param array<CheckoutPaymentDto>|null $payments
     */
    public static function create(
        Checkout $checkout,
        ?TripDto $trip = null,
        ?ContactDto $billingContact = null,
        ?AddressDto $billingAddress = null,
        ?array $items = null,
        ?array $payments = null,
        ?string $pqId = null,
    ): self {
        return new self($checkout, $trip, $billingContact, $billingAddress, $items, $payments, $pqId);
    }

    public function getLockObject(): Checkout
    {
        return $this->checkout;
    }
}
