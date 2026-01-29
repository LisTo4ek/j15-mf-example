<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidItemsAmount extends Constraint
{
    public const WRONG_ITEMS_AMOUNT_ERROR = '2b3d95a0-e5a1-4449-85bf-cf06e525c228';

    public string $message = 'Invalid items amount. It must be positive.';
}
