<?php

declare(strict_types=1);

namespace App\Api\Validation;

use Symfony\Component\Validator\Context\ExecutionContextInterface;

trait EnumValidatorTrait
{
    public function validateEnum(
        mixed $value,
        ContainsValidEnumValue|ContainsArrayOfValidEnumValues $constraint,
        ExecutionContextInterface $context,
        string $code,
    ): void {
        $enumClass = $constraint->enumClass;

        if (\is_subclass_of($enumClass, \BackedEnum::class)) {
            $cases = \array_map(static fn (\BackedEnum $enum) => $enum->value, $enumClass::cases());
        } else {
            $cases = \array_map(static fn (\UnitEnum $enum) => $enum->name, $enumClass::cases());
        }

        if (!\in_array($value, $cases, true)) {
            $message = \sprintf(
                $constraint->message,
                \implode(',', $cases)
            );

            $context->buildViolation($message)
                ->setCode($code)
                ->addViolation();
        }
    }
}
