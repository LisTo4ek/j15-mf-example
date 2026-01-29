<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\ProviderAccount;

use App\Entity\Enum\Provider;
use App\Entity\ProviderAccount;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class ProviderAccountWithAffirmProviderInactiveFixture extends Fixture
{
    public const PROVIDER = Provider::AFFIRM;

    public const ACCOUNT = 'affirm_account_1';

    public const REFERENCE = '7e49054c-1ddc-4205-be84-4e0f301e71f7';

    public function load(ObjectManager $manager): void
    {
        $providerAccount = new ProviderAccount();

        $providerAccount->setProvider(self::PROVIDER);
        $providerAccount->setAccount(self::ACCOUNT);
        $providerAccount->setSettings(
            [
                'some_settings' => 'some_value',
                'some_other_settings' => 'some_other_value',
            ]
        );
        $providerAccount->setActive(false);

        $manager->persist($providerAccount);
        $manager->flush();

        $this->addReference(self::REFERENCE, $providerAccount);
    }
}
