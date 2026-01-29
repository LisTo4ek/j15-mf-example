<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidProvider extends Constraint
{
    public const INVALID_PROVIDER_ERROR_CODE = '1c47529f-16b6-4c65-94e3-93d52db3c8a9';
    public const INVALID_PROVIDER_ERROR_MESSAGE = 'Invalid Provider.';
    public const INVALID_PROVIDER_VALUE_ERROR_CODE = 'e7a6f4a8-9c45-49a4-80f1-7c9e9f2b1f4a';
    public const INVALID_PROVIDER_VALUE_ERROR_MESSAGE = 'Invalid Provider Value.';
}
