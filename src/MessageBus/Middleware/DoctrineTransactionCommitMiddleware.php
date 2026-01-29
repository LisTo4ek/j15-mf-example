<?php

declare(strict_types=1);

namespace App\MessageBus\Middleware;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\StackInterface;

final class DoctrineTransactionCommitMiddleware extends AbstractDoctrineMiddleware
{
    protected function handleForManager(
        EntityManagerInterface $entityManager,
        Envelope $envelope,
        StackInterface $stack
    ): Envelope {
        $entityManager->beginTransaction();
        try {
            return $stack->next()->handle($envelope, $stack);
        } finally {
            $entityManager->flush();
            $entityManager->commit();
        }
    }
}
