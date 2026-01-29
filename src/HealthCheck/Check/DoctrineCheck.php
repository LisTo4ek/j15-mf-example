<?php

declare(strict_types=1);

namespace App\HealthCheck\Check;

use App\HealthCheck\Dto\CheckDto;
use Doctrine\ORM\EntityManagerInterface;

readonly class DoctrineCheck extends ContainerAwareCheck
{
    private const NAME = 'doctrine';

    public function check(): CheckDto
    {
        try {
            /** @var EntityManagerInterface $entityManager */
            $entityManager = $this->container->get('doctrine.orm.entity_manager');
            $con = $entityManager->getConnection();
            $con->executeQuery($con->getDatabasePlatform()->getDummySelectSQL())->free();
        } catch (\Throwable $e) {
            return new CheckDto(self::NAME, false, $e->getMessage());
        }

        return new CheckDto(self::NAME, true, 'ok');
    }
}
