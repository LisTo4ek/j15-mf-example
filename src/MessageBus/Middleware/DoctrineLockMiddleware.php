<?php

declare(strict_types=1);

namespace App\MessageBus\Middleware;

use App\MessageBus\LockIdMessageInterface;
use App\MessageBus\LockObjectMessageInterface;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;

final class DoctrineLockMiddleware extends AbstractDoctrineMiddleware
{
    /**
     * @param EntityManager $entityManager
     *
     * @throws ORMException
     * @throws ExceptionInterface
     */
    protected function handleForManager(
        EntityManagerInterface $entityManager,
        Envelope $envelope,
        StackInterface $stack,
    ): Envelope {
        $message = $envelope->getMessage();

        $lockObject = $this->getLockObject($entityManager, $message);
        if ($lockObject) {
            $entityManager->refresh($lockObject, LockMode::PESSIMISTIC_WRITE);
        }

        return $stack->next()->handle($envelope, $stack);
    }

    /**
     * @param EntityManager $entityManager
     *
     * @throws ORMException
     */
    private function getLockObject(EntityManagerInterface $entityManager, object $message): ?object
    {
        if ($message instanceof LockObjectMessageInterface) {
            return $message->getLockObject();
        }

        if ($message instanceof LockIdMessageInterface) {
            return $entityManager->find($message->getLockObjectClass(), $message->getLockObjectId());
        }

        return null;
    }
}
