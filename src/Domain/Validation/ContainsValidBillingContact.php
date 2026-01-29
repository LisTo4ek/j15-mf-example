<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidBillingContact extends Constraint
{
    public const NOT_VALID_BILLING_CONTACT_ERROR = '8fda2384-dc20-4aa4-afb3-d3767f28c2b6';

    public string $message = 'Valid billing contact must be specified.';
}
