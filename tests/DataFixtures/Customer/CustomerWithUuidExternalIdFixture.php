<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Customer;

use App\Entity\Customer;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CustomerWithUuidExternalIdFixture extends Fixture
{
    public const EXTERNAL_ID = 'f3739035-65f8-4052-8267-19c25a7e9b9b';

    public const REFERENCE = '17b18d56-2944-467f-919f-62b810a47fd6';

    public function load(ObjectManager $manager): void
    {
        $customer = new Customer(
            self::EXTERNAL_ID
        );

        $manager->persist($customer);
        $manager->flush();

        $this->addReference(self::REFERENCE, $customer);
    }
}
