<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsArrayOfValidEnumValuesValidator extends ConstraintValidator
{
    use EnumValidatorTrait;

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsArrayOfValidEnumValues) {
            throw new UnexpectedTypeException($constraint, ContainsArrayOfValidEnumValues::class);
        }

        if ($value === null || $value === []) {
            return;
        }

        if (!is_array($value)) {
            throw new UnexpectedTypeException($value, 'array');
        }

        foreach ($value as $item) {
            $this->validateEnum(
                $item,
                $constraint,
                $this->context,
                $constraint::NO_ENUM_VALUE_ERROR
            );
        }
    }
}
