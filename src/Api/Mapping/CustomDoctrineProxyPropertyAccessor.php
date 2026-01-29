<?php

declare(strict_types=1);

namespace App\Api\Mapping;

use AutoMapperPlus\PropertyAccessor\PropertyAccessor;
use Doctrine\Persistence\Proxy;

final class CustomDoctrineProxyPropertyAccessor extends PropertyAccessor
{
    /**
     * @param object $object
     */
    public function getProperty($object, string $propertyName): mixed
    {
        if ($object instanceof Proxy) {
            if (!$object->__isInitialized()) {
                $object->__load();
            }
        }

        return parent::getProperty($object, $propertyName);
    }

    /**
     * @param object $object
     */
    public function hasProperty($object, string $propertyName): bool
    {
        if ($object instanceof Proxy) {
            if (!$object->__isInitialized()) {
                $object->__load();
            }
        }

        return parent::hasProperty($object, $propertyName);
    }

    /**
     * @param object $object
     */
    protected function getPrivate($object, string $propertyName): mixed
    {
        $value = parent::getPrivate($object, $propertyName);
        if ($value instanceof Proxy) {
            if (!$value->__isInitialized()) {
                $value->__load();
            }
        }

        return $value;
    }
}
