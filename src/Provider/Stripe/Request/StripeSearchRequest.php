<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Request;

use App\Provider\Common\Request\ProviderRequest;
use App\Provider\Stripe\Request\Resource\StripeQuery;

final class StripeSearchRequest extends ProviderRequest
{
    private function __construct(
        protected readonly StripeQuery $query,
    ) {
    }

    public static function create(
        StripeQuery $query,
    ): self {
        return new self($query);
    }
}
