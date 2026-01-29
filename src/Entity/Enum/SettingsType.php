<?php

declare(strict_types=1);

namespace App\Entity\Enum;

enum SettingsType: string
{
    case STRING = 'string';
    case INTEGER = 'integer';
    case BOOLEAN = 'bool';
}
