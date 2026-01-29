<?php

declare(strict_types=1);

namespace App\Provider\Yapily\Enum;

enum YapilyStatus: string
{
    case ACCEPTED = 'ACCEPTED';
    case COMPLETED = 'COMPLETED';
    case FAILED = 'FAILED';
    case DECLINED = 'DECLINED';
    case PENDING = 'PENDING';
    case NOT_FOUND = 'NOT_FOUND';
    case COMPLETED_SETTLEMENT_IN_PROCESS = 'COMPLETED_SETTLEMENT_IN_PROCESS';
    case EXPIRED = 'EXPIRED';
    case UNKNOWN = 'UNKNOWN';
    case ERROR = 'ERROR';
}
