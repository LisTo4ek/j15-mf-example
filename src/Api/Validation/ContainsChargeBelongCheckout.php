<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsChargeBelongCheckout extends Constraint
{
    public const NOT_BELONG_ENTITY_ERROR = '7807c945-14c2-4ac2-9bf0-73b14cf93063';

    public string $message = "Charge with id [%s] doesn't belong to checkout.";
}
