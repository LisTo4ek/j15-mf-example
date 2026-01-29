<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response;

use App\Provider\Common\Response\ProviderResponse;
use JMS\Serializer\Annotation as JMS;

abstract class StripeResponse extends ProviderResponse
{
    protected ?string $id = null;

    protected ?string $object = null;

    #[JMS\Type("DateTimeImmutable<'U'>")]
    protected ?\DateTimeImmutable $created = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getObject(): ?string
    {
        return $this->object;
    }

    public function getCreated(): ?\DateTimeImmutable
    {
        return $this->created;
    }
}
