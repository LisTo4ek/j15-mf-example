<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Response\Resource;

use JMS\Serializer\Annotation as JMS;

final class StripeRefunds
{
    /** @var array<StripeRefund> */
    #[JMS\Type('array<' . StripeRefund::class . '>')]
    protected array $data = [];

    /** @return array<StripeRefund> */
    public function getData(): array
    {
        return $this->data;
    }
}
