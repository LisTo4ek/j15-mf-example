<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\PointsCard;

use App\Entity\Points;
use App\Entity\PointsCard;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class AmexPlatinumPointsCardFixture extends Fixture
{
    public const POINTS_TYPE = 'amex';
    public const TITLE = 'Amex Platinum';

    public const REFERENCE = '1d350322-054c-4f26-83c6-cdd16f7f3388';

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
