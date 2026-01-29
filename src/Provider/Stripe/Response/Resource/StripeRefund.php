<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;

class StripeRefund
{
    protected ?string $id = null;

    protected ?int $amount = null;

    protected ?string $status = null;

    #[JMS\Type("DateTimeImmutable<'U'>")]
    protected ?\DateTimeImmutable $created = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getCreated(): ?\DateTimeImmutable
    {
        return $this->created;
    }
}
