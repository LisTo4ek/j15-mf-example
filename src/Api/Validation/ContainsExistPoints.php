<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsExistPoints extends Constraint
{
    public const NO_FOUND_POINTS_ERROR = '1ecc7ee6-a758-41de-99f6-27d65c00504d';

    public string $message = 'Points with name [%s] is unknown.';
}
