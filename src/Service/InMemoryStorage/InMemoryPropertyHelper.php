<?php

declare(strict_types=1);

namespace App\Service\InMemoryStorage;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\Proxy;

class InMemoryPropertyHelper
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @return array<string, mixed>
     *
     * @throws \ReflectionException
     */
    public function getProperties(mixed $object): array
    {
        $properties = $this->getReflectionProperties($object);

        $values = [];
        foreach ($properties as $property) {
            $attribute = $property->getAttributes(InMemoryProperty::class)[0] ?? null;

            if ($attribute) {
                $name = $property->getName();
                if (\method_exists($object, 'get' . \ucfirst($name))) {
                    /** @phpstan-ignore method.dynamicName */
                    $value = $object->{'get' . \ucfirst($name)}();
                    $values[$name] = $value;
                }
            }
        }

        return $values;
    }

    /**
     * @return array<int, mixed>
     *
     * @throws \ReflectionException
     */
    public function getPropertiesName(mixed $object): array
    {
        $properties = $this->getReflectionProperties($object);

        $propertiesName = [];
        foreach ($properties as $property) {
            $attribute = $property->getAttributes(InMemoryProperty::class)[0] ?? null;

            if ($attribute) {
                $propertiesName[] = $property->getName();
            }
        }

        return $propertiesName;
    }

    /**
     * @return array<\ReflectionProperty>
     *
     * @throws \ReflectionException
     */
    private function getReflectionProperties(mixed $object): array
    {
        $realClass = $object::class;
        if ($object instanceof Proxy) {
            $realClass = $this->entityManager->getClassMetadata($realClass)->getName();
        }

        return (new \ReflectionClass($realClass))->getProperties();
    }
}
