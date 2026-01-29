<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidEnumValueValidator extends ConstraintValidator
{
    use EnumValidatorTrait;

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidEnumValue) {
            throw new UnexpectedTypeException($constraint, ContainsValidEnumValue::class);
        }

        if ($value === null || $value === '') {
            return;
        }

        $this->validateEnum(
            $value,
            $constraint,
            $this->context,
            $constraint::NO_ENUM_VALUE_ERROR,
        );
    }
}
