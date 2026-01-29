<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Tests\Helpers\MockLoaderTrait;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

abstract class MockAwareTestCase extends KernelTestCase
{
    use MockLoaderTrait;

    /**
     * @throws \Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        static::loadMocks(static::getTestMocks());
    }

    /**
     * @return array<string|mixed>
     */
    protected static function getTestMocks(): array
    {
        return [];
    }
}
