<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidStatusValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidStatus) {
            throw new UnexpectedTypeException($constraint, ContainsValidStatus::class);
        }

        if (empty($value) || !\method_exists($value, 'getStatus')) {
            return;
        }

        if (!$this->isValidStatus($value, $constraint)) {
            $message = $this->getErrorMessage($constraint);

            $this->context->buildViolation($message)
                ->setCode($constraint::WRONG_STATUS_ERROR)
                ->addViolation();
        }
    }

    private function isValidStatus(mixed $value, ContainsValidStatus $constraint): bool
    {
        return \in_array(
            $value->getStatus(),
            $constraint->expectedStatuses,
            true
        );
    }

    private function getErrorMessage(ContainsValidStatus $constraint): string
    {
        return \sprintf(
            $constraint->message,
            \implode(',', $this->extractExpectedStatuses($constraint))
        );
    }

    /**
     * @return array<string>
     */
    private function extractExpectedStatuses(ContainsValidStatus $constraint): array
    {
        return \array_map(
            static function (\BackedEnum|string $status): string {
                if ($status instanceof \BackedEnum) {
                    return $status->value;
                }

                return $status;
            },
            $constraint->expectedStatuses
        );
    }
}
