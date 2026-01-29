<?php

declare(strict_types=1);

namespace App\Tests\Helpers;

use Doctrine\ORM\EntityManager;
use Symfony\Component\HttpKernel\KernelInterface;

trait DoctrineTrait
{
    protected ?EntityManager $em = null;

    protected function upDoctrine(KernelInterface $kernel): void
    {
        $container = $kernel->getContainer();

        $this->em = $container->get('doctrine')->getManager();
    }

    protected function downDoctrine(): void
    {
        $this->em->close();
        $this->em = null;
    }
}
