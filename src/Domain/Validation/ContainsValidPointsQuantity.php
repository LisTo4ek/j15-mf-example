<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidPointsQuantity extends Constraint
{
    public const NOT_VALID_MIN_VALUE_QUANTITY_ERROR = 'abba3abe-b7f4-4f24-b73c-e1351cff0476';
    public const NOT_VALID_MAX_VALUE_QUANTITY_ERROR = 'f4d9eb1b-dfb6-48f1-a8d7-cc67b1d02d48';

    public string $minAmountInvalidValueMessage = 'Quantity must be more then %s.';
    public string $maxAmountInvalidValueMessage = 'Quantity must be less then %s.';
}
