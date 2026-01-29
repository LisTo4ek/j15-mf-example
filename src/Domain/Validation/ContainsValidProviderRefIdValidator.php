<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Entity\CheckoutCharge;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidProviderRefIdValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidProviderRefId) {
            throw new UnexpectedTypeException($constraint, ContainsValidProviderRefId::class);
        }

        if (!$value instanceof CheckoutCharge) {
            return;
        }

        if (empty($value->getProviderRefId())) {
            $this->context->buildViolation($constraint->message)
                ->setCode($constraint::EMPTY_PROVIDER_REF_ID_ERROR)
                ->addViolation();
        }
    }
}
