<?php

declare(strict_types=1);

namespace App\Tests\Unit\Api\Validation;

enum TestBackedStringEnum: string
{
    case CASE_1 = 'CASE_1';
    case CASE_2 = 'CS';
}
