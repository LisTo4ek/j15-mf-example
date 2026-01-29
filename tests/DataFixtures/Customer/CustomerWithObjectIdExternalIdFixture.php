<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\Customer;

use App\Entity\Customer;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class CustomerWithObjectIdExternalIdFixture extends Fixture
{
    public const EXTERNAL_ID = '62c309b5e69801b939ec4400';

    public const REFERENCE = 'cc35092d-2a50-4585-a0a2-99f2b87f7d97';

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
