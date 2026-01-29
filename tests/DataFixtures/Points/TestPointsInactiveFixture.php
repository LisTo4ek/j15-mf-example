<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Points;

use App\Entity\Enum\Currency;
use App\Entity\Points;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class TestPointsInactiveFixture extends Fixture
{
    public const TYPE = 'test';
    public const MIN_AMOUNT = 100;
    public const MAX_AMOUNT = 10000;
    public const RATE = 1.01;
    public const CURRENCY = Currency::USD;

    public const REFERENCE = '83dd18cd-2fcf-46de-85ef-644e0f9c903b';

    public function load(ObjectManager $manager): void
    {
        $points = new Points(
            self::TYPE,
            self::MIN_AMOUNT,
            self::MAX_AMOUNT,
            self::RATE,
            self::CURRENCY,
            false
        );

        $manager->persist($points);
        $manager->flush();

        $this->addReference(self::REFERENCE, $points);
    }
}
