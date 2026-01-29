<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsArrayOfValidEnumValues extends Constraint
{
    public const NO_ENUM_VALUE_ERROR = '90a908f8-fa2c-45c2-90a4-905485d245c5';

    public string $message = 'Invalid value. Supported values: %s.';

    public function __construct(
        public string $enumClass,
        $options = null,
        ?array $groups = null,
        $payload = null
    ) {
        if (!\is_subclass_of($this->enumClass, \UnitEnum::class)) {
            throw new UnexpectedTypeException($this->enumClass, \UnitEnum::class);
        }

        parent::__construct($options, $groups, $payload);
    }
}
