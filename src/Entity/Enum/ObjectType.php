<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum ObjectType
{
    case CHARGE;
    case TRANSACTION;
}
