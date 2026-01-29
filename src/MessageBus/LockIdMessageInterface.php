<?php

declare(strict_types=1);

namespace App\MessageBus;

interface LockIdMessageInterface
{
    public function getLockObjectId(): int|string;

    /**
     * @return class-string
     */
    public function getLockObjectClass(): string;
}
