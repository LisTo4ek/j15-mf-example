<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Message;

use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\PaymentOption;
use App\Entity\Enum\Provider;
use App\MessageBus\MessageInterface;
use Symfony\Component\Uid\Uuid;

final readonly class CheckoutGetListMessage implements MessageInterface
{
    /**
     * @param array<string|Uuid>|null           $ids
     * @param array<string|CheckoutStatus>|null $statuses
     * @param array<string|Provider>|null       $providers
     * @param array<string|PaymentOption>|null  $paymentOptions
     */
    public function __construct(
        public int $limit,
        public int $offset,
        public string $sortBy,
        public bool $sortDir,
        public ?array $ids,
        public ?array $statuses,
        public ?\DateTimeInterface $dateFrom,
        public ?\DateTimeInterface $dateTo,
        public ?\DateTimeInterface $createdFrom,
        public ?\DateTimeInterface $createdTo,
        public ?string $customerId,
        public ?string $externalId,
        public ?array $providers,
        public ?string $currency,
        public ?array $paymentOptions,
        public ?string $flowType,
        public ?string $refId,
        public ?string $customerExternalId,
        public ?string $search,
    ) {
    }
}
