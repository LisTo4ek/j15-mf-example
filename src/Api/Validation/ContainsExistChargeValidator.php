<?php

declare(strict_types=1);

namespace App\Api\Validation;

use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsExistChargeValidator extends ConstraintValidator
{
    public function __construct(
        private readonly CheckoutChargeRepository $repository,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsExistCharge) {
            throw new UnexpectedTypeException($constraint, ContainsExistCharge::class);
        }

        if ($value === null || $value === '') {
            return;
        }

        if (!$this->repository->find($value)) {
            $this->context->buildViolation(\sprintf($constraint->message, $value))
                ->setCode($constraint::NO_FOUND_ENTITY_ERROR)
                ->addViolation();
        }
    }
}
