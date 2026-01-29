<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Message;

use App\Domain\Checkout\Dto\AddressDto;
use App\Domain\Checkout\Dto\CheckoutCreateDto;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\ContactDto;
use App\Domain\Checkout\Dto\TripDto;
use App\Domain\Customer\Dto\CustomerDto;
use App\Domain\Validation\ContainsValidItemsAmount;
use App\MessageBus\MessageInterface;
use Symfony\Component\Uid\Uuid;

final readonly class CheckoutCreateMessage implements MessageInterface
{
    /**
     * @param array<CheckoutItemDto> $items
     */
    public function __construct(
        public CheckoutCreateDto $checkout,
        public ?CustomerDto $customer,
        public ?TripDto $trip,
        public ?ContactDto $billingContact,
        public ?AddressDto $billingAddress,
        #[ContainsValidItemsAmount]
        public array $items,
        public ?Uuid $idempotencyKey,
    ) {
    }
}
