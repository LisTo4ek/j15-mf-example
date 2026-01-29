<?php

declare(strict_types=1);

namespace App\Security;

use App\Security\Entity\AdminUser;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\EntityUserProvider;

class AdminUserProvider extends EntityUserProvider
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AdminUser::class);
    }
}
