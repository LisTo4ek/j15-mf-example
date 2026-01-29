<?php

declare(strict_types=1);

namespace App\Api\Resolver;

use App\Entity\Checkout;
use App\Entity\IdempotencyKey;
use App\Entity\Refund;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class IdempotencyArgumentResolver implements ValueResolverInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private MapEntity $defaults = new MapEntity(),
        private string $defaultClass = Checkout::class,
    ) {
    }

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        $attribute = $argument->getAttributesOfType(MapEntity::class, ArgumentMetadata::IS_INSTANCEOF)[0]
            ?? null;

        if (!$attribute) {
            return [];
        }

        $object = null;

        $idempotencyHeaderKey = $request->headers->get('idempotency-key');

        if (!$idempotencyHeaderKey) {
            return [$object];
        }

        $options = $argument->getAttributes(MapEntity::class, ArgumentMetadata::IS_INSTANCEOF);
        $options = ($options[0] ?? $this->defaults)->withDefaults($this->defaults, $argument->getType())
            ?? $this->defaultClass;

        /** @var IdempotencyKey|null $idempotencyKey */
        $idempotencyKey = $this->em->find(IdempotencyKey::class, $idempotencyHeaderKey);

        if (!$idempotencyKey) {
            return [$object];
        }

        /** @var Checkout|Refund|null $object */
        $object = $this->em->find($options->class, $idempotencyKey->getEntityId());

        return [$object];
    }
}
