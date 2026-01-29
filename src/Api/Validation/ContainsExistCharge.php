<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsExistCharge extends Constraint
{
    public const NO_FOUND_ENTITY_ERROR = '63ab345a-d255-4160-82c4-6d6c3055dbf0';

    public string $message = "Charge with id [%s] doesn't exist.";
}
