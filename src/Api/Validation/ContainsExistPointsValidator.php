<?php

declare(strict_types=1);

namespace App\Api\Validation;

use App\Entity\Points;
use App\Repository\Points\PointsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ContainsExistPointsValidator extends ConstraintValidator
{
    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsExistPoints) {
            throw new UnexpectedTypeException($constraint, ContainsExistPoints::class);
        }

        if ($value === null || $value === '') {
            return;
        }

        if (!$this->isExist($value)) {
            $this->context->buildViolation(\sprintf($constraint->message, $value))
                ->setCode($constraint::NO_FOUND_POINTS_ERROR)
                ->addViolation();
        }
    }

    private function isExist(string $type): bool
    {
        /** @var PointsRepository $repository */
        $repository = $this->em->getRepository(Points::class);
        $mutator = $repository->buildMutator()
            ->withTypes($type)
            ->withActive();

        $result = $repository->fetchOne($mutator);

        return $result !== null;
    }
}
