<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Points;

use App\Entity\Points;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class AmexNotActivePointsFixture extends Fixture
{
    public const TYPE = 'amex';

    public const REFERENCE = '8bc3c34a-430d-4973-b941-cd7a2f5f27ef';

    public function load(ObjectManager $manager): void
    {
        /** @var Points $points */
        $points = $manager->find(Points::class, self::TYPE);

        $points->setActive(false);

        $manager->flush();

        $this->addReference(self::REFERENCE, $points);
    }
}
