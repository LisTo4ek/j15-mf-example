<?php

declare(strict_types=1);

namespace App\Provider\NetBanx\Response;

enum NetBanxStatus: string
{
    case ACCEPTED = 'ACCEPTED';
    case ERROR = 'ERROR';
    case DECLINED = 'DECLINED';
    case NOT_FOUND = 'NOT FOUND';
    case PENDING = 'PENDING';
}
