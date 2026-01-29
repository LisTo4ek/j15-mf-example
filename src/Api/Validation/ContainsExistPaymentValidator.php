<?php

declare(strict_types=1);

namespace App\Api\Validation;

use App\Entity\CheckoutPayment;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsExistPaymentValidator extends ConstraintValidator
{
    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
    }

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsExistPayment) {
            throw new UnexpectedTypeException($constraint, ContainsExistPayment::class);
        }

        if ($value === null || $value === '') {
            return;
        }

        if (!$this->em->find(CheckoutPayment::class, $value)) {
            $this->context->buildViolation(\sprintf($constraint->message, $value))
                ->setCode($constraint::NO_FOUND_ENTITY_ERROR)
                ->addViolation();
        }
    }
}
