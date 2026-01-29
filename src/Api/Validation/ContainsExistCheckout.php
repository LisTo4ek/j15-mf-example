<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsExistCheckout extends Constraint
{
    public const NO_FOUND_ENTITY_ERROR = '129b6fc8-4ce0-4764-8d19-8603dd603d0b';

    public string $message = "Checkout with id [%s] doesn't exist.";
}
