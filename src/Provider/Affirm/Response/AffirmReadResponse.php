<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Response;

use App\Api\Validation\ContainsValidEnumValue; // TODO: move this constraint to the correct namespace (library)
use App\Provider\Affirm\Enum\AffirmStatus;
use App\Provider\Affirm\Response\Resource\AffirmEvent;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

abstract class AffirmReadResponse extends AffirmResponse
{
    #[Assert\NotBlank]
    protected ?string $id = null;

    #[Assert\NotBlank]
    protected ?string $checkoutId = null;

    protected ?string $orderId = null;

    #[Assert\NotBlank]
    #[Assert\Positive]
    protected ?int $amount = null;

    #[Assert\PositiveOrZero]
    protected ?int $amountRefunded = null;

    #[Assert\NotBlank]
    protected ?string $currency = null;

    #[JMS\Type('DateTimeImmutable')]
    protected ?\DateTimeImmutable $created = null;

    /**
     * @var array<AffirmEvent>|null
     */
    #[Assert\Valid]
    #[JMS\Type('array<' . AffirmEvent::class . '>')]
    protected ?array $events = null;

    #[Assert\NotBlank]
    #[ContainsValidEnumValue(enumClass: AffirmStatus::class)]
    protected ?string $status = null;

    public function getId(): string
    {
        return $this->id ?? '';
    }

    public function getCheckoutId(): string
    {
        return $this->checkoutId ?? '';
    }

    public function getOrderId(): ?string
    {
        return $this->orderId;
    }

    public function getAmount(): int
    {
        return $this->amount ?? 0;
    }

    public function getAmountRefunded(): int
    {
        return $this->amountRefunded ?? 0;
    }

    public function getCurrency(): string
    {
        return $this->currency ?? '';
    }

    public function getCreated(): ?\DateTimeImmutable
    {
        return $this->created;
    }

    /**
     * @return array<AffirmEvent>
     */
    public function getEvents(): array
    {
        return $this->events ?? [];
    }

    public function getStatus(): AffirmStatus
    {
        return AffirmStatus::from($this->status);
    }
}
