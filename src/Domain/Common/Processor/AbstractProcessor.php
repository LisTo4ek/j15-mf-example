<?php

declare(strict_types=1);

namespace App\Domain\Common\Processor;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

abstract class AbstractProcessor
{
    public function __construct(
        protected readonly EntityManagerInterface $manager,
        protected readonly MessageBusInterface $bus,
    ) {
    }
}
