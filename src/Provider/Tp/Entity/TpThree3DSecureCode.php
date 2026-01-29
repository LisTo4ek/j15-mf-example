<?php

declare(strict_types=1);

namespace App\Provider\Tp\Entity;

enum TpThree3DSecureCode: string
{
    case FAILED_1 = '00';
    case FAILED_2 = '07';
    case ATTEMPT_ACKNOWLEDGED_1 = '01';
    case ATTEMPT_ACKNOWLEDGED_2 = '06';
    case AUTHENTICATED_1 = '02';
    case AUTHENTICATED_2 = '05';
}
