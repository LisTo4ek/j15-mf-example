<?php

declare(strict_types=1);

namespace App\App\Fixtures\DevEnv;

use App\App\Enum\EnvEnum;
use App\Security\Entity\AdminUser;
use App\Security\Entity\Role;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdminUserFixture extends Fixture implements FixtureGroupInterface
{
    private const string USER_EMAIL = 'local-dev-admin@business-class.com';
    private const string USER_PASS = 'WRiIk6429x0LXh';

    public function __construct(
        private readonly UserPasswordHasherInterface $hasher,
    ) {
    }

    public static function getGroups(): array
    {
        return [EnvEnum::DEV->getFixtureGroup()];
    }

    public function load(ObjectManager $manager): void
    {
        if ((string) \getenv('APP_ENV') !== EnvEnum::DEV->value) {
            return;
        }

        if ($manager->getRepository(AdminUser::class)->findOneBy(['email' => self::USER_EMAIL])) {
            return;
        }

        $user = new AdminUser();
        $passwordHash = $this->hasher->hashPassword($user, self::USER_PASS);

        $user
            ->setEmail(self::USER_EMAIL)
            ->setRoles([Role::ROLE_ADMIN, Role::ROLE_SUPER_ADMIN, Role::ROLE_DEVELOPER, Role::ROLE_USER])
            ->setPassword($passwordHash);

        $manager->persist($user);
        $manager->flush();
    }
}
