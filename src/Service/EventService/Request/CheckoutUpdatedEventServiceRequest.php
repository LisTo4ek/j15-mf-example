<?php

declare(strict_types=1);

namespace App\Service\EventService\Request;

use App\Service\EventService\Request\Resource\CheckoutUpdatedResource;

class CheckoutUpdatedEventServiceRequest extends EventEventServiceRequest
{
    private const NAME = 'ps.checkout-payment-updated';

    private function __construct(
        object $data,
        string $url,
    ) {
        parent::__construct(self::NAME, $data, $url);
    }

    public static function create(
        string $url,
        CheckoutUpdatedResource $data,
    ): self {
        return new self($data, $url);
    }
}
