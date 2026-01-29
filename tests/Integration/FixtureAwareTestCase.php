<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Tests\Helpers\FixtureLoaderTrait;

abstract class FixtureAwareTestCase extends MockAwareTestCase
{
    use FixtureLoaderTrait;

    protected function setUp(): void
    {
        parent::setUp();

        $this->upFixtureLoader(self::$kernel);
    }

    protected function tearDown(): void
    {
        $this->downFixtureLoader();

        parent::tearDown();
    }
}
