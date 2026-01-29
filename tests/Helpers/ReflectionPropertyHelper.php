<?php

namespace App\Tests\Helpers;

abstract class ReflectionPropertyHelper
{
    public static function rflSetProperty(object $object, string $name, mixed $value): void
    {
        $rfl = new \ReflectionProperty(\get_class($object), $name);
        $rfl->setAccessible(true);
        $rfl->setValue($object, $value);
    }
}
