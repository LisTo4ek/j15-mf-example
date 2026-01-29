<?php

declare(strict_types=1);

namespace App\MessageBus;

interface LockObjectMessageInterface
{
    public function getLockObject(): object;
}
