<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Settings;

use App\Entity\Settings;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CheckTripStatusEnabledFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $settingsRepository = $manager->getRepository(Settings::class);

        $settings = $settingsRepository->findOneBy(['name' => 'check_trip_status_enabled']);

        $settings->setValue('1');

        $manager->flush();
    }
}
