<?php

declare(strict_types=1);

namespace App\Domain\Validation;

use App\Domain\Checkout\Dto\PointsDetailsDto;
use App\Entity\Points;
use App\Repository\Points\PointsRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsValidPointsQuantityValidator extends ConstraintValidator
{
    public function __construct(
        private readonly PointsRepository $repository,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsValidPointsQuantity) {
            throw new UnexpectedTypeException($constraint, ContainsValidPointsQuantity::class);
        }

        $points = $this->getPoints();

        if (!$points) {
            return;
        }

        if ($value < $points->getMinAmount()) {
            $this->context->buildViolation(\sprintf($constraint->minAmountInvalidValueMessage, $points->getMinAmount()))
                ->setCode($constraint::NOT_VALID_MIN_VALUE_QUANTITY_ERROR)
                ->addViolation();
        }

        if ($value > $points->getMaxAmount()) {
            $this->context->buildViolation(\sprintf($constraint->maxAmountInvalidValueMessage, $points->getMaxAmount()))
                ->setCode($constraint::NOT_VALID_MAX_VALUE_QUANTITY_ERROR)
                ->addViolation();
        }
    }

    private function getPoints(): ?Points
    {
        $pointDetails = $this->context->getObject();
        if (!\is_a($pointDetails, PointsDetailsDto::class)) {
            return null;
        }

        try {
            return $this->repository->findActive($pointDetails->type);
        } catch (\Throwable) {
            return null;
        }
    }
}
