<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Dto;

enum StripeTransactionStatus: string
{
    case SUCCEEDED = 'succeeded';
    case PENDING = 'pending';
    case FAILED = 'failed';
}
