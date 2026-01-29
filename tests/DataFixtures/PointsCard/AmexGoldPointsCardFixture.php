<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\PointsCard;

use App\Entity\Points;
use App\Entity\PointsCard;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class AmexGoldPointsCardFixture extends Fixture
{
    public const POINTS_TYPE = 'amex';
    public const TITLE = 'Amex Gold';

    public const REFERENCE = 'f1cecbd0-e0a8-4dc9-8225-c27a1a74e156';

    public function load(ObjectManager $manager): void
    {
        /** @var Points $points */
        $points = $manager->find(Points::class, self::POINTS_TYPE);

        $pointsCard = new PointsCard(
            $points,
            self::TITLE,
        );

        $manager->persist($pointsCard);
        $manager->flush();

        $this->addReference(self::REFERENCE, $pointsCard);
    }
}
