<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ContainsValidEnumValue extends Constraint
{
    public const NO_ENUM_VALUE_ERROR = '73e355e5-f92f-4e41-b34b-ead99822f3e8';

    public string $message = 'Invalid value. Supported values: %s.';

    /**
     * @param class-string $enumClass
     */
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
