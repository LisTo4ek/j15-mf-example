<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\AdminUser;

use App\Security\Entity\AdminUser;
use App\Security\Entity\Role;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AdminUserRoleDeveloperFixture extends Fixture
{
    public const string REFERENCE = '49068949-e02d-4d58-80e3-b63fda63b4d4';
    public const string EMAIL = 'dev@test.com';
    public const string PASSWORD = 'test';

    public function load(ObjectManager $manager): void
    {
        $roles = [
            Role::ROLE_USER,
            Role::ROLE_DEVELOPER,
        ];

        $user = new AdminUser();
        $user->setEmail(self::EMAIL);
        $user->setPassword(self::PASSWORD);
        $user->setActive(true);
        $user->setRoles($roles);

        $manager->persist($user);
        $manager->flush();

        $this->addReference(self::REFERENCE, $user);
    }
}
