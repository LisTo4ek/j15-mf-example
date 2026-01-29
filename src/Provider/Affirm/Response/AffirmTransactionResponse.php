<?php

declare(strict_types=1);

namespace App\Provider\Affirm\Response;

use App\Api\Validation\ContainsValidEnumValue; // TODO: move this constraint to the correct namespace (library)
use App\Provider\Affirm\Enum\AffirmTransactionType;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

abstract class AffirmTransactionResponse extends AffirmResponse
{
    #[Assert\NotBlank]
    protected ?string $id = null;

    #[Assert\NotBlank]
    #[ContainsValidEnumValue(enumClass: AffirmTransactionType::class)]
    protected ?string $type = null;

    protected ?string $referenceId = null;

    protected ?string $transactionId = null;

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

    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function getOrderId(): ?string
    {
        return $this->orderId;
    }

    public function getType(): AffirmTransactionType
    {
        return AffirmTransactionType::from($this->type);
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function getCreated(): ?\DateTimeImmutable
    {
        return $this->created;
    }
}
