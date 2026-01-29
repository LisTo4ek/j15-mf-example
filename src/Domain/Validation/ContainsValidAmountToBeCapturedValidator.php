<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\CheckoutCharge;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidAmountToBeCapturedValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidAmountToBeCaptured) {
            throw new UnexpectedTypeException($constraint, ContainsValidAmountToBeCaptured::class);
        }

        if ($value === null) {
            return;
        }

        $value = (float) $value;

        if (!$this->isValidAmount($value)) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::WRONG_AMOUNT_TO_BE_CAPTURED_ERROR)
                ->addViolation();
        }
    }

    private function isValidAmount(float $amount): bool
    {
        $charge = $this->getCharge();
        if (!$charge) {
            return true;
        }

        return $amount <= $charge->getAmount();
    }

    private function getCharge(): ?CheckoutCharge
    {
        $rootObject = $this->context->getRoot();
        if (!$rootObject || empty($rootObject->charge)) {
            return null;
        }

        return $rootObject->charge;
    }
}
