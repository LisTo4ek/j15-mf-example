<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsExistPayment extends Constraint
{
    public const NO_FOUND_ENTITY_ERROR = 'b7eaa573-b192-458c-af6f-1878515573b1';

    public string $message = "Payment with id [%s] doesn't exist.";
}
