<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsNotEmptyItems extends Constraint
{
    public const EMPTY_ITEMS_ERROR = 'a57f3ae2-5b5b-423d-b79b-147f54ba7e23';

    public string $message = 'Checkout contained not empty items. Clear items not possible.';
}
