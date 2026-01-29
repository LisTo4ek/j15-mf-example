<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsNotEmptyCheckoutCharges extends Constraint
{
    public const EMPTY_CHARGES_ERROR = 'd2f91ef8-0319-458e-9e49-11e34a3af022';

    public string $message = 'Charges are empty.';
}
