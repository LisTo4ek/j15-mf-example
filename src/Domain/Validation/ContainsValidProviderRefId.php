<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidProviderRefId extends Constraint
{
    public const EMPTY_PROVIDER_REF_ID_ERROR = 'c396952d-5222-4a6e-a76f-543e726b3d8a';

    public string $message = 'Provider reference id is empty.';
}
