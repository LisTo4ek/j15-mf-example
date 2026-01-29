<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidTypeValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidType) {
            throw new UnexpectedTypeException($constraint, ContainsValidType::class);
        }

        if (empty($value) || !\method_exists($value, 'getType')) {
            return;
        }

        if (!$this->isValidType($value, $constraint)) {
            $message = $this->getErrorMessage($constraint);

            $this->context->buildViolation($message)
                ->setCode(ContainsValidType::WRONG_TYPE_ERROR)
                ->addViolation();
        }
    }

    private function isValidType(mixed $value, ContainsValidType $constraint): bool
    {
        return \in_array(
            $value->getType(),
            $constraint->expectedTypes,
            true
        );
    }

    private function getErrorMessage(ContainsValidType $constraint): string
    {
        return \sprintf(
            $constraint->message,
            \implode(',', $this->extractExpectedTypes($constraint))
        );
    }

    /**
     * @return array<string>
     */
    private function extractExpectedTypes(ContainsValidType $constraint): array
    {
        return \array_map(
            static function (\BackedEnum|string $status): string {
                if ($status instanceof \BackedEnum) {
                    return $status->value;
                }

                return $status;
            },
            $constraint->expectedTypes
        );
    }
}
