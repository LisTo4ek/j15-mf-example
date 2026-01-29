<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures\AdminUser;

use App\Security\Entity\AdminUser;
use App\Security\Entity\Role;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AdminUserRoleAdminFixture extends Fixture
{
    public const string REFERENCE = '0aea2174-6089-48a1-a2ff-df0899ed4160';
    public const string EMAIL = 'admin@test.com';
    public const string TEST_PASSWORD = 'test';

    public function load(ObjectManager $manager): void
    {
        $roles = [
            Role::ROLE_USER,
            Role::ROLE_ADMIN,
        ];

        $user = new AdminUser();
        $user->setEmail(self::EMAIL);
        $user->setPassword(self::TEST_PASSWORD);
        $user->setActive(true);
        $user->setRoles($roles);

        $manager->persist($user);
        $manager->flush();

        $this->addReference(self::REFERENCE, $user);
    }
}
