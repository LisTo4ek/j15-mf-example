<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Response\Resource;

use App\Provider\Affirm\Enum\AffirmTransactionType;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

class AffirmEvent
{
    #[Assert\NotBlank]
    protected ?string $id = null;

    #[Assert\NotBlank]
    protected ?string $type = null;

    protected ?string $orderId = null;

    #[Assert\Positive]
    protected ?int $amount = null;

    protected ?string $currency = null;

    #[JMS\Type('DateTimeImmutable')]
    protected ?\DateTimeImmutable $created = null;

    public function getId(): string
    {
        return $this->id ?? '';
    }

    public function getOrderId(): ?string
    {
        return $this->orderId;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function getType(): AffirmTransactionType
    {
        return AffirmTransactionType::from($this->type);
    }

    public function getCreated(): ?\DateTimeImmutable
    {
        return $this->created;
    }
}
