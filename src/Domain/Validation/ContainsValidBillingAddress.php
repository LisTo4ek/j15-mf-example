<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidBillingAddress extends Constraint
{
    public const NOT_VALID_BILLING_ADDRESS_ERROR = '70a7dedd-796b-4847-afd2-7a99bff9becb';

    public string $message = 'Valid billing address must be specified.';
}
