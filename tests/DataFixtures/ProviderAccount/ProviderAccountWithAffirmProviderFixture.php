<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\ProviderAccount;

use App\Entity\Enum\Provider;
use App\Entity\ProviderAccount;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class ProviderAccountWithAffirmProviderFixture extends Fixture
{
    public const Provider PROVIDER = Provider::AFFIRM;
    public const string ACCOUNT = 'default';
    public const string REFERENCE = 'cd65d927-e9b7-496f-8ef7-76e49dec33fb';

    public function load(ObjectManager $manager): void
    {
        $providerAccount = new ProviderAccount();

        $providerAccount->setProvider(self::PROVIDER);
        $providerAccount->setAccount(self::ACCOUNT);
        $providerAccount->setSettings(
            [
                'testMode' => true,
                'publicKey' => 'test_public_key',
                'privateKey' => 'test_private_key',
                'productKey' => 'test_product_key',
            ]
        );

        $manager->persist($providerAccount);
        $manager->flush();

        $this->addReference(self::REFERENCE, $providerAccount);
    }
}
