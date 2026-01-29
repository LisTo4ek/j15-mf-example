<?php

declare(strict_types=1);

namespace App\Repository\Settings;

use App\Entity\Settings;
use App\Repository\EntityRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Settings|null find(mixed $id, LockMode|int|null $lockMode = null, int|null $lockVersion = null)
 */
class SettingsRepository extends EntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Settings::class);
    }

    public function findByName(string $name): ?Settings
    {
        return $this->find($name);
    }
}
