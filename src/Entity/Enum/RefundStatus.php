<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum RefundStatus: string
{
    case CREATED = 'CREATED';
    case CANCELED = 'CANCELED';
    case PENDING = 'PENDING';
    case OK = 'OK';
    case FAILED = 'FAILED';
}
