<?php

declare(strict_types=1);

namespace App\Service\EventService\Request\Resource;

use JMS\Serializer\Annotation as JMS;

final class CheckoutUpdatedResource
{
    private function __construct(
        #[JMS\SerializedName('checkoutId')]
        protected readonly string $checkoutId,
    ) {
    }

    public static function create(string $checkoutId): self
    {
        return new self($checkoutId);
    }
}
