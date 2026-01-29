<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsNotEmptyCheckoutItems extends Constraint
{
    public const EMPTY_ITEMS_ERROR = 'e7eedbd1-a03c-4be9-aaff-68f68201a406';

    public string $message = 'Items are empty.';
}
