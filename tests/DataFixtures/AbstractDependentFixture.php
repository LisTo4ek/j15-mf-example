<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

abstract class AbstractDependentFixture extends Fixture implements DependentFixtureInterface
{
    abstract public function getDependencies(): array;
}
