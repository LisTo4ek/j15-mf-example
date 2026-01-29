<?php

declare(strict_types=1);

namespace App\Domain\Common\Dto;

enum ResultStatus
{
    case OK;
    case VALIDATION_ERROR;
    case NOT_FOUND;
    case SYSTEM_ERROR;
}
