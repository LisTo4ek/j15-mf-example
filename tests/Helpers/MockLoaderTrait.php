<?php

namespace App\Tests\Helpers;

trait MockLoaderTrait
{
    /**
     * @param array<string, mixed> $mocks
     */
    public static function loadMocks(array $mocks = []): void
    {
        $container = static::getContainer();

        foreach ($mocks as $originalClass => $mock) {
            $container->set(
                $originalClass,
                $mock
            );
        }
    }
}
