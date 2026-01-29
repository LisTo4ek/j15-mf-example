<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;

final class StripeCharges
{
    /** @var array<StripeCharge> */
    #[JMS\Type('array<' . StripeCharge::class . '>')]
    protected array $data = [];

    /** @return array<StripeCharge> */
    public function getData(): array
    {
        return $this->data;
    }
}
